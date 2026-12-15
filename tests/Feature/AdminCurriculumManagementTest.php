<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Module;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCurriculumManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_manage_course_modules_lessons_and_exercises(): void
    {
        $adminRole = Role::create(['name' => 'administrator']);
        $instructorRole = Role::create(['name' => 'instruktur']);
        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'email_verified_at' => now(),
        ]);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $category = Category::create([
            'name' => 'JavaScript Programming',
            'slug' => 'javascript-programming',
            'is_active' => true,
        ]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'JavaScript Uji Admin',
            'slug' => 'javascript-uji-admin',
            'description' => 'Kursus untuk pengujian pengelolaan kurikulum.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 60,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.courses.index'))
            ->assertOk()
            ->assertSee(route('admin.assignments.index', $course), false)
            ->assertSee(route('admin.quizzes.index', $course), false);

        $this->actingAs($admin)
            ->get(route('admin.modules.index', $course))
            ->assertOk()
            ->assertSee(route('admin.modules.store', $course), false);

        $this->actingAs($admin)
            ->post(route('admin.modules.store', $course), [
                'title' => 'Dasar JavaScript',
                'description' => 'Konsep dasar dan praktik.',
                'sort_order' => 1,
            ])
            ->assertRedirect();
        $module = Module::query()->where('course_id', $course->id)->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.modules.update', [$course, $module]), [
                'title' => 'Dasar JavaScript Diperbarui',
                'description' => 'Modul yang sudah diperbarui.',
                'sort_order' => 2,
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->get(route('admin.lessons.create', $course))
            ->assertOk()
            ->assertSee(route('admin.lessons.store', $course), false);

        $this->actingAs($admin)
            ->post(route('admin.lessons.store', $course), [
                'course_module_id' => $module->id,
                'title' => 'Function JavaScript',
                'content' => 'Fungsi membungkus operasi yang dapat digunakan kembali.',
                'duration_minutes' => 25,
                'sort_order' => 1,
                'is_free' => '1',
            ])
            ->assertRedirect(route('admin.lessons.index', $course));

        $this->actingAs($admin)
            ->get(route('admin.lessons.index', $course))
            ->assertOk()
            ->assertSee('Function JavaScript');

        $lesson = $module->lessons()->firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.exercises.index', [$course, $lesson]))
            ->assertOk()
            ->assertSee(route('admin.exercises.store', [$course, $lesson]), false);

        $this->actingAs($admin)
            ->post(route('admin.exercises.store', [$course, $lesson]), [
                'title' => 'Uji function',
                'description' => 'Buat fungsi yang mengubah nilai masukan.',
                'instructions' => 'Implementasikan fungsi dan uji hasilnya.',
                'difficulty' => 'beginner',
                'language' => 'javascript',
                'starter_code' => 'function transform(value) { return value; }',
                'hint' => 'Gunakan nilai parameter.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('course_modules', [
            'id' => $module->id,
            'title' => 'Dasar JavaScript Diperbarui',
            'sort_order' => 2,
        ]);
        $this->assertDatabaseHas('lessons', [
            'course_module_id' => $module->id,
            'title' => 'Function JavaScript',
        ]);
        $this->assertDatabaseHas('exercises', [
            'lesson_id' => $lesson->id,
            'title' => 'Uji function',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.assignments.index', $course))
            ->assertOk()
            ->assertSee(route('admin.assignments.store', $course), false);

        $this->actingAs($admin)
            ->post(route('admin.assignments.store', $course), [
                'title' => 'Tugas Dasar JavaScript',
                'description' => 'Buat demonstrasi fungsi JavaScript.',
                'max_score' => 100,
            ])
            ->assertRedirect();
        $assignment = Assignment::query()->where('course_id', $course->id)->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.assignments.update', [$course, $assignment]), [
                'title' => 'Tugas Function JavaScript',
                'description' => 'Kirimkan implementasi beserta langkah pengujian.',
                'max_score' => 80,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('assignments', [
            'id' => $assignment->id,
            'title' => 'Tugas Function JavaScript',
            'max_score' => 80,
        ]);
    }
}
