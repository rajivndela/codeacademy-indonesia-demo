<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurriculumSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_html_starter_curriculum_is_complete_idempotent_and_rendered_as_markdown(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $course = Course::where('slug', 'html-fundamental-dari-nol')->firstOrFail();
        $cssCourse = Course::where('slug', 'css-mastery-dari-nol')->firstOrFail();
        $javascriptCourse = Course::where('slug', 'javascript-programming-dari-nol')->firstOrFail();
        $phpCourse = Course::where('slug', 'php-programming-dari-nol')->firstOrFail();
        $mysqlCourse = Course::where('slug', 'mysql-database-dari-nol')->firstOrFail();
        $laravelCourse = Course::where('slug', 'laravel-framework-dari-nol')->firstOrFail();
        $this->assertDatabaseCount('categories', 20);
        $this->assertDatabaseCount('courses', 6);
        $this->assertDatabaseCount('course_modules', 60);
        $this->assertDatabaseCount('lessons', 60);
        $this->assertDatabaseCount('quizzes', 66);
        $this->assertDatabaseCount('questions', 720);
        $this->assertDatabaseCount('assignments', 6);
        $this->assertSame(
            [10, 10, 10, 10, 10, 10, 10, 10, 10, 10],
            Quiz::where('course_id', $course->id)
                ->where('type', 'quiz')
                ->withCount('questions')
                ->orderBy('id')
                ->pluck('questions_count')
                ->all(),
        );
        $this->assertSame(
            [10, 10, 10, 10, 10, 10, 10, 10, 10, 10],
            Quiz::where('course_id', $cssCourse->id)
                ->where('type', 'quiz')
                ->withCount('questions')
                ->orderBy('id')
                ->pluck('questions_count')
                ->all(),
        );
        $this->assertSame(
            [10, 10, 10, 10, 10, 10, 10, 10, 10, 10],
            Quiz::where('course_id', $javascriptCourse->id)
                ->where('type', 'quiz')
                ->withCount('questions')
                ->orderBy('id')
                ->pluck('questions_count')
                ->all(),
        );
        $this->assertSame(
            [10, 10, 10, 10, 10, 10, 10, 10, 10, 10],
            Quiz::where('course_id', $phpCourse->id)
                ->where('type', 'quiz')
                ->withCount('questions')
                ->orderBy('id')
                ->pluck('questions_count')
                ->all(),
        );
        $this->assertSame(
            [10, 10, 10, 10, 10, 10, 10, 10, 10, 10],
            Quiz::where('course_id', $mysqlCourse->id)
                ->where('type', 'quiz')
                ->withCount('questions')
                ->orderBy('id')
                ->pluck('questions_count')
                ->all(),
        );
        $this->assertSame(
            [10, 10, 10, 10, 10, 10, 10, 10, 10, 10],
            Quiz::where('course_id', $laravelCourse->id)
                ->where('type', 'quiz')
                ->withCount('questions')
                ->orderBy('id')
                ->pluck('questions_count')
                ->all(),
        );
        $this->assertSame(
            20,
            Quiz::where('course_id', $course->id)
                ->where('type', 'exam')
                ->firstOrFail()
                ->questions()
                ->count(),
        );
        $this->assertSame(
            20,
            Quiz::where('course_id', $cssCourse->id)
                ->where('type', 'exam')
                ->firstOrFail()
                ->questions()
                ->count(),
        );
        $this->assertSame(
            20,
            Quiz::where('course_id', $javascriptCourse->id)
                ->where('type', 'exam')
                ->firstOrFail()
                ->questions()
                ->count(),
        );
        $this->assertSame(
            20,
            Quiz::where('course_id', $phpCourse->id)
                ->where('type', 'exam')
                ->firstOrFail()
                ->questions()
                ->count(),
        );
        $this->assertSame(
            20,
            Quiz::where('course_id', $mysqlCourse->id)
                ->where('type', 'exam')
                ->firstOrFail()
                ->questions()
                ->count(),
        );
        $this->assertSame(
            20,
            Quiz::where('course_id', $laravelCourse->id)
                ->where('type', 'exam')
                ->firstOrFail()
                ->questions()
                ->count(),
        );
        $this->assertDatabaseHas('assignments', [
            'course_id' => $course->id,
            'title' => 'Proyek Akhir: Website Portofolio',
            'max_score' => 100,
        ]);
        $this->assertDatabaseHas('assignments', [
            'course_id' => $cssCourse->id,
            'title' => 'Proyek Akhir: Responsive Landing Page',
            'max_score' => 100,
        ]);
        $this->assertDatabaseHas('assignments', [
            'course_id' => $javascriptCourse->id,
            'title' => 'Proyek Akhir: To-do List Interaktif',
            'max_score' => 100,
        ]);
        $this->assertDatabaseHas('assignments', [
            'course_id' => $phpCourse->id,
            'title' => 'Proyek Akhir: Sistem Data Siswa',
            'max_score' => 100,
        ]);
        $this->assertDatabaseHas('assignments', [
            'course_id' => $mysqlCourse->id,
            'title' => 'Proyek Akhir: Database Sistem Sekolah',
            'max_score' => 100,
        ]);
        $this->assertDatabaseHas('assignments', [
            'course_id' => $laravelCourse->id,
            'title' => 'Proyek Akhir: Sistem Manajemen Kursus',
            'max_score' => 100,
        ]);

        $student = User::where('email', 'siswa@codeacademy.test')->firstOrFail();
        $lesson = Lesson::where('slug', 'pengenalan-html')->firstOrFail();
        Enrollment::firstOrCreate(
            ['user_id' => $student->id, 'course_id' => $course->id],
            ['enrolled_at' => now()],
        );

        $this->actingAs($student)
            ->get(route('student.learning.lesson', [$course, $lesson]))
            ->assertOk()
            ->assertSee('<h2>Tujuan belajar</h2>', false)
            ->assertSee('<pre><code class="language-html">', false)
            ->assertSee('Belajar HTML');

        $lesson->update(['content' => "# Materi\n\n<script>alert(1)</script>"]);
        $this->actingAs($student)
            ->get(route('student.learning.lesson', [$course, $lesson]))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
