<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Exercise;
use App\Models\ExerciseSubmission;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Role;
use App\Models\User;
use App\Models\VideoWatchProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LearningToolsTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_uploads_private_video_and_enrolled_student_resumes_playback(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        [$instructor, $student, $course, $lesson] = $this->makeLearningFixture();

        $this->actingAs($instructor)
            ->put(route('instructor.lessons.update', [$course, $lesson]), [
                'course_module_id' => $lesson->module->id,
                'title' => 'Video pengantar',
                'duration_minutes' => 4,
                'sort_order' => 2,
                'is_free' => 1,
                'content' => 'Materi tambahan.',
                'video_title' => 'Pengantar HTML',
                'video_description' => 'Video materi pertama.',
                'video_duration_seconds' => 120,
                'video' => UploadedFile::fake()->create('pengantar.mp4', 100, 'video/mp4'),
                'video_thumbnail' => UploadedFile::fake()->image('thumbnail.jpg'),
            ])
            ->assertRedirect(route('instructor.lessons.index', $course))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $video = $lesson->videos()->firstOrFail();
        Storage::disk('local')->assertExists($video->file_path);
        Storage::disk('local')->assertExists($video->thumbnail_path);
        Storage::disk('public')->assertMissing($video->file_path);

        $this->actingAs($student)
            ->get(route('student.learning.video', [$course, $lesson, $video]))
            ->assertForbidden();

        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('student.learning.video', [$course, $lesson, $video]))
            ->assertOk()
            ->assertHeader('Content-Type', 'video/mp4');

        $this->actingAs($student)
            ->postJson(route('student.learning.video.progress', [$course, $lesson, $video]), [
                'position_seconds' => 30,
            ])
            ->assertOk()
            ->assertJson(['position_seconds' => 30, 'completed' => false]);

        $this->actingAs($student)
            ->postJson(route('student.learning.video.progress', [$course, $lesson, $video]), [
                'position_seconds' => 115,
            ])
            ->assertOk()
            ->assertJson(['position_seconds' => 115, 'completed' => true]);

        $this->actingAs($student)
            ->get(route('student.learning.lesson', [$course, $lesson]))
            ->assertOk()
            ->assertSee('data-resume-seconds="115"', false)
            ->assertSee('Video selesai ditonton.');

        $this->assertDatabaseHas('video_watch_progress', [
            'user_id' => $student->id,
            'lesson_video_id' => $video->id,
            'position_seconds' => 115,
        ]);
    }

    public function test_lesson_keeps_playing_legacy_public_video_paths(): void
    {
        Storage::fake('public');
        [, $student, $course, $lesson] = $this->makeLearningFixture();
        $lesson->update(['video_url' => 'lessons/legacy-intro.mp4']);
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('student.learning.lesson', [$course, $lesson]))
            ->assertOk()
            ->assertSee('storage/lessons/legacy-intro.mp4', false);
    }

    public function test_exercise_submission_requires_enrollment_and_instructor_acceptance_unlocks_solution(): void
    {
        [$instructor, $student, $course, $lesson] = $this->makeLearningFixture();
        $exercise = Exercise::create([
            'lesson_id' => $lesson->id,
            'created_by' => $instructor->id,
            'title' => 'Buat heading',
            'description' => 'Tampilkan heading utama.',
            'instructions' => 'Buat satu heading HTML utama.',
            'difficulty' => 'beginner',
            'language' => 'html',
            'starter_code' => '<h1></h1>',
            'hint' => 'Gunakan elemen h1.',
            'solution' => '<h1>Belajar HTML</h1>',
            'sort_order' => 1,
        ]);

        $this->actingAs($student)
            ->post(route('student.exercises.submit', [$course, $lesson, $exercise]), ['code' => '<h1>Belajar</h1>'])
            ->assertForbidden();

        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('student.learning.lesson', [$course, $lesson]))
            ->assertOk()
            ->assertDontSee('<h1>Belajar HTML</h1>', false);

        $this->actingAs($student)
            ->post(route('student.exercises.submit', [$course, $lesson, $exercise]), ['code' => '<h1>Belajar</h1>'])
            ->assertSessionHas('success');

        $submission = ExerciseSubmission::firstOrFail();
        $this->actingAs($instructor)
            ->post(route('instructor.exercises.grade', [$course, $lesson, $exercise, $submission]), [
                'status' => 'accepted',
                'score' => 90,
                'feedback' => 'Bagus.',
            ])
            ->assertSessionHas('success');

        $this->actingAs($student)
            ->get(route('student.learning.lesson', [$course, $lesson]))
            ->assertOk()
            ->assertSee('Selesai dan diterima')
            ->assertSee('&lt;h1&gt;Belajar HTML&lt;/h1&gt;', false);
    }

    /**
     * @return array{User, User, Course, Lesson}
     */
    private function makeLearningFixture(): array
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $studentRole = Role::create(['name' => 'siswa']);
        $instructor = User::factory()->create([
            'role_id' => $instructorRole->id,
            'email_verified_at' => now(),
        ]);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $category = Category::create([
            'name' => 'Materi',
            'slug' => 'materi-'.uniqid(),
            'is_active' => true,
        ]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Kursus latihan dan video',
            'slug' => 'kursus-latihan-'.uniqid(),
            'description' => 'Kursus untuk pengujian fitur pembelajaran.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 60,
        ]);
        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Modul pertama',
            'sort_order' => 1,
        ]);
        $lesson = Lesson::create([
            'course_module_id' => $module->id,
            'title' => 'Pelajaran pertama',
            'slug' => 'pelajaran-'.uniqid(),
            'content' => 'Materi pengujian.',
            'duration_minutes' => 10,
            'sort_order' => 1,
            'is_free' => true,
        ]);

        return [$instructor, $student, $course, $lesson];
    }
}
