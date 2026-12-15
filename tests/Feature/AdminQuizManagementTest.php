<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminQuizManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_create_a_final_exam_for_a_course(): void
    {
        $adminRole = Role::create(['name' => 'administrator']);
        $instructorRole = Role::create(['name' => 'instruktur']);
        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'email_verified_at' => now(),
        ]);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $category = Category::create([
            'name' => 'HTML Fundamental',
            'slug' => 'html-fundamental',
            'is_active' => true,
        ]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'HTML Uji Admin',
            'slug' => 'html-uji-admin',
            'description' => 'Kursus untuk menguji manajemen ujian administrator.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 60,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.quizzes.index', $course))
            ->assertOk()
            ->assertSee(route('admin.quizzes.store', $course), false);

        $this->actingAs($admin)
            ->post(route('admin.quizzes.store', $course), [
                'title' => 'Ujian Akhir HTML',
                'description' => 'Penilaian akhir materi HTML.',
                'type' => 'exam',
                'duration_minutes' => 60,
                'passing_grade' => 75,
                'attempt_limit' => 2,
                'shuffle_questions' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('quizzes', [
            'course_id' => $course->id,
            'title' => 'Ujian Akhir HTML',
            'type' => 'exam',
            'passing_grade' => 75,
        ]);
    }
}
