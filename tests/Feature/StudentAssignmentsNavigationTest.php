<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAssignmentsNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_find_enrolled_course_assignments_from_the_navigation(): void
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $studentRole = Role::create(['name' => 'siswa']);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'email_verified_at' => now(),
        ]);
        $category = Category::create([
            'name' => 'Materi',
            'slug' => 'materi',
            'is_active' => true,
        ]);
        $freeCourse = $this->makeCourse($category->id, $instructor->id, 'kursus-gratis', false);
        $premiumCourse = $this->makeCourse($category->id, $instructor->id, 'kursus-premium', true);

        foreach ([$freeCourse, $premiumCourse] as $course) {
            Enrollment::create([
                'user_id' => $student->id,
                'course_id' => $course->id,
                'enrolled_at' => now(),
            ]);
        }

        $freeAssignment = $this->makeAssignment($freeCourse, $instructor, 'Tugas kursus gratis');
        $this->makeAssignment($premiumCourse, $instructor, 'Tugas kursus premium');

        $this->actingAs($student)
            ->get(route('student.assignments.mine'))
            ->assertOk()
            ->assertSee('Tugas saya')
            ->assertSee('Tugas kursus gratis')
            ->assertDontSee('Tugas kursus premium')
            ->assertSee(route('student.assignments.submit', [$freeCourse, $freeAssignment]), false);
    }

    private function makeCourse(int $categoryId, int $instructorId, string $slug, bool $premium): Course
    {
        return Course::create([
            'category_id' => $categoryId,
            'instructor_id' => $instructorId,
            'title' => $slug,
            'slug' => $slug,
            'description' => 'Kursus untuk pengujian menu tugas.',
            'level' => 'pemula',
            'is_premium' => $premium,
            'price' => $premium ? 99000 : 0,
            'status' => 'published',
            'duration_minutes' => 60,
        ]);
    }

    private function makeAssignment(Course $course, User $instructor, string $title): Assignment
    {
        return Assignment::create([
            'course_id' => $course->id,
            'created_by' => $instructor->id,
            'title' => $title,
            'description' => 'Selesaikan latihan dan kumpulkan hasilnya.',
            'max_score' => 100,
        ]);
    }
}
