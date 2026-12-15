<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_enrolled_premium_course_without_active_subscription_links_to_premium_instead_of_lesson(): void
    {
        $student = $this->makeStudent();
        [$course, $lesson] = $this->makeCourseWithLesson();
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertViewHas('unfinishedEnrollments', 0)
            ->assertSee('Akses kursus ini memerlukan langganan Premium aktif.')
            ->assertSee(route('student.premium.index'))
            ->assertDontSee(route('student.learning.lesson', [$course, $lesson]));
    }

    public function test_student_with_active_premium_can_continue_the_enrolled_premium_course(): void
    {
        $student = $this->makeStudent();
        [$course, $lesson] = $this->makeCourseWithLesson();
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);
        $plan = Plan::create([
            'name' => 'Premium Bulanan',
            'slug' => 'premium-bulanan',
            'billing_cycle' => 'monthly',
            'price' => 50000,
            'duration_days' => 30,
            'is_active' => true,
        ]);
        Subscription::create([
            'user_id' => $student->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(30),
        ]);

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertViewHas('unfinishedEnrollments', 1)
            ->assertSee('Lanjutkan belajar')
            ->assertSee(route('student.learning.lesson', [$course, $lesson]))
            ->assertDontSee('Akses kursus ini memerlukan langganan Premium aktif.');
    }

    public function test_premium_lesson_redirects_to_actionable_subscription_page_when_access_is_inactive(): void
    {
        $student = $this->makeStudent();
        [$course, $lesson] = $this->makeCourseWithLesson();
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('student.learning.lesson', [$course, $lesson]))
            ->assertRedirect(route('student.premium.index'))
            ->assertSessionHas('warning', 'Kursus ini memerlukan langganan Premium aktif untuk membuka materi.');
    }

    private function makeStudent(): User
    {
        $role = Role::create(['name' => 'siswa']);

        return User::factory()->create([
            'role_id' => $role->id,
            'email_verified_at' => now(),
        ]);
    }

    /**
     * @return array{Course, Lesson}
     */
    private function makeCourseWithLesson(): array
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $instructor = User::factory()->create([
            'role_id' => $instructorRole->id,
            'email_verified_at' => now(),
        ]);
        $category = Category::create([
            'name' => 'Pengembangan Web',
            'slug' => 'pengembangan-web',
            'is_active' => true,
        ]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Kursus premium',
            'slug' => 'kursus-premium',
            'description' => 'Materi pemrograman.',
            'level' => 'pemula',
            'is_premium' => true,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 30,
        ]);
        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Modul pertama',
            'sort_order' => 1,
        ]);
        $lesson = Lesson::create([
            'course_module_id' => $module->id,
            'title' => 'Pelajaran pertama',
            'slug' => 'pelajaran-pertama',
            'content' => 'Materi pembelajaran.',
            'duration_minutes' => 10,
            'sort_order' => 1,
            'is_free' => false,
        ]);

        return [$course, $lesson];
    }
}
