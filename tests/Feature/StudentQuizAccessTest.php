<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Plan;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Role;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentQuizAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_premium_quiz_routes_require_an_active_subscription_even_for_existing_attempts(): void
    {
        $student = $this->makeStudent();
        $course = $this->makePremiumCourse();
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);
        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Kuis Premium',
            'type' => 'quiz',
            'passing_grade' => 70,
            'attempt_limit' => 3,
        ]);
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $student->id,
            'started_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('student.quiz.show', $quiz))
            ->assertRedirect(route('student.premium.index'))
            ->assertSessionHas('warning');

        $this->actingAs($student)
            ->post(route('student.quiz.start', $quiz))
            ->assertRedirect(route('student.premium.index'));

        $this->actingAs($student)
            ->get(route('student.quiz.attempt', [$quiz, $attempt]))
            ->assertRedirect(route('student.premium.index'));

        $this->actingAs($student)
            ->post(route('student.quiz.submit', [$quiz, $attempt]), ['answers' => []])
            ->assertRedirect(route('student.premium.index'));

        $this->actingAs($student)
            ->get(route('student.quiz.result', [$quiz, $attempt]))
            ->assertRedirect(route('student.premium.index'));

        $this->assertDatabaseCount('quiz_attempts', 1);
        $this->assertDatabaseCount('quiz_answers', 0);
    }

    public function test_enrolled_student_with_active_premium_can_open_premium_quiz(): void
    {
        $student = $this->makeStudent();
        $course = $this->makePremiumCourse();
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
        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Kuis Premium',
            'type' => 'quiz',
            'passing_grade' => 70,
            'attempt_limit' => 3,
        ]);

        $this->actingAs($student)
            ->get(route('student.quiz.show', $quiz))
            ->assertOk()
            ->assertSee('Kuis Premium');
    }

    private function makeStudent(): User
    {
        $role = Role::create(['name' => 'siswa']);

        return User::factory()->create([
            'role_id' => $role->id,
            'email_verified_at' => now(),
        ]);
    }

    private function makePremiumCourse(): Course
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $instructor = User::factory()->create([
            'role_id' => $instructorRole->id,
            'email_verified_at' => now(),
        ]);
        $category = Category::create([
            'name' => 'Kursus Ujian',
            'slug' => 'kursus-ujian',
            'is_active' => true,
        ]);

        return Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Kursus Ujian Premium',
            'slug' => 'kursus-ujian-premium',
            'description' => 'Kursus premium untuk menguji otorisasi kuis.',
            'level' => 'menengah',
            'is_premium' => true,
            'price' => 99000,
            'status' => 'published',
            'duration_minutes' => 60,
        ]);
    }
}
