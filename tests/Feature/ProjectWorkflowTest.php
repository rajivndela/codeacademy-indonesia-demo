<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Project;
use App\Models\ProjectSubmission;
use App\Models\Role;
use App\Models\User;
use App\Models\Assignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_enrolled_student_can_submit_and_resubmit_a_project(): void
    {
        [$course, $student] = $this->makeEnrolledStudentCourse();
        $project = $this->makeProject($course);

        $this->actingAs($student)
            ->get(route('student.projects.index'))
            ->assertOk()
            ->assertSee($project->title);

        $this->actingAs($student)
            ->post(route('student.projects.submit', [$course, $project]), [
                'answer' => 'Aplikasi portofolio selesai.',
                'project_url' => 'https://example.test/portfolio',
            ])
            ->assertRedirect();

        $submission = ProjectSubmission::query()->where('project_id', $project->id)->firstOrFail();
        $submission->update(['score' => 80, 'feedback' => 'Bagus', 'reviewed_at' => now()]);

        $this->actingAs($student)
            ->post(route('student.projects.submit', [$course, $project]), [
                'answer' => 'Portofolio diperbarui.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('project_submissions', [
            'id' => $submission->id,
            'answer' => 'Portofolio diperbarui.',
            'score' => null,
            'feedback' => null,
            'reviewed_at' => null,
        ]);
    }

    public function test_instructor_cannot_manage_another_instructors_project(): void
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $owner = User::factory()->create(['role_id' => $instructorRole->id]);
        $otherInstructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $category = Category::create([
            'name' => 'Web',
            'slug' => 'web',
            'is_active' => true,
        ]);
        $course = $this->makeCourse($category->id, $owner->id);
        $project = $this->makeProject($course);

        $this->actingAs($otherInstructor)
            ->get(route('instructor.projects.index', $course))
            ->assertForbidden();

        $this->actingAs($owner)
            ->get(route('instructor.projects.index', $course))
            ->assertOk()
            ->assertSee($project->title);
    }

    public function test_instructor_can_grade_a_submitted_project(): void
    {
        [$course, $student] = $this->makeEnrolledStudentCourse();
        $project = $this->makeProject($course);
        $submission = $project->submissions()->create([
            'user_id' => $student->id,
            'answer' => 'Proyek telah dikumpulkan.',
            'submitted_at' => now(),
        ]);

        $this->actingAs($course->instructor)
            ->post(route('instructor.projects.submissions.grade', [$course, $project, $submission]), [
                'score' => 92,
                'feedback' => 'Kriteria proyek terpenuhi dengan baik.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('project_submissions', [
            'id' => $submission->id,
            'score' => 92,
            'feedback' => 'Kriteria proyek terpenuhi dengan baik.',
        ]);
        $this->assertNotNull($submission->fresh()->reviewed_at);
    }

    public function test_student_cannot_submit_a_project_without_course_enrollment(): void
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $studentRole = Role::create(['name' => 'siswa']);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $category = Category::create([
            'name' => 'Web',
            'slug' => 'web',
            'is_active' => true,
        ]);
        $course = $this->makeCourse($category->id, $instructor->id);
        $project = $this->makeProject($course);

        $this->actingAs($student)
            ->post(route('student.projects.submit', [$course, $project]), [
                'answer' => 'Pengumpulan tanpa enrollment.',
            ])
            ->assertForbidden();
    }

    public function test_curriculum_projects_seeder_maps_existing_final_assignments_idempotently(): void
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $category = Category::create([
            'name' => 'HTML Fundamental',
            'slug' => 'html-fundamental',
            'is_active' => true,
        ]);
        $course = $this->makeCourse($category->id, $instructor->id);
        Assignment::create([
            'course_id' => $course->id,
            'created_by' => $instructor->id,
            'title' => 'Proyek Akhir: Website Portofolio',
            'description' => 'Buat portofolio yang semantik dan responsif.',
            'max_score' => 100,
        ]);

        $this->seed(\Database\Seeders\CurriculumProjectsSeeder::class);
        $project = Project::query()->where('course_id', $course->id)->firstOrFail();
        $project->update(['description' => 'Deskripsi yang sudah disunting instruktur.']);

        $this->seed(\Database\Seeders\CurriculumProjectsSeeder::class);

        $this->assertDatabaseCount('projects', 1);
        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'description' => 'Deskripsi yang sudah disunting instruktur.',
            'status' => 'published',
        ]);
    }

    private function makeEnrolledStudentCourse(): array
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $studentRole = Role::create(['name' => 'siswa']);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $category = Category::create([
            'name' => 'Web',
            'slug' => 'web',
            'is_active' => true,
        ]);
        $course = $this->makeCourse($category->id, $instructor->id);
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);

        return [$course, $student];
    }

    private function makeCourse(int $categoryId, int $instructorId): Course
    {
        return Course::create([
            'category_id' => $categoryId,
            'instructor_id' => $instructorId,
            'title' => 'Kursus Uji Proyek',
            'slug' => 'kursus-uji-proyek-'.$instructorId,
            'description' => 'Kursus untuk pengujian pengumpulan proyek.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 60,
        ]);
    }

    private function makeProject(Course $course): Project
    {
        return $course->projects()->create([
            'created_by' => $course->instructor_id,
            'title' => 'Proyek Portofolio Web',
            'objective' => 'Menerapkan materi kursus.',
            'description' => 'Bangun portofolio yang responsif.',
            'requirements' => 'Gunakan HTML dan CSS.',
            'instructions' => 'Buat halaman, uji tampilan, lalu kumpulkan.',
            'rubric' => 'Kelengkapan, aksesibilitas, dan responsivitas.',
            'max_score' => 100,
            'status' => 'published',
        ]);
    }
}
