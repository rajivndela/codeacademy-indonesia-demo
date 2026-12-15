<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCourseDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_course_with_lessons_renders_for_a_guest(): void
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $category = Category::create([
            'name' => 'Kursus Uji',
            'slug' => 'kursus-uji',
            'is_active' => true,
        ]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Kursus Detail Publik',
            'slug' => 'kursus-detail-publik',
            'description' => 'Kursus yang dapat dilihat pengunjung.',
            'level' => 'pemula',
            'is_premium' => false,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 30,
        ]);
        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Modul Pertama',
            'sort_order' => 1,
        ]);
        Lesson::create([
            'course_module_id' => $module->id,
            'title' => 'Pelajaran Pertama',
            'slug' => 'pelajaran-pertama',
            'content' => 'Materi pengantar.',
            'duration_minutes' => 30,
            'sort_order' => 1,
            'is_free' => true,
        ]);

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Kurikulum kursus')
            ->assertSee('Modul Pertama')
            ->assertSee('Pelajaran Pertama')
            ->assertSee('Gratis')
            ->assertSee('Daftar untuk mulai belajar');
    }

    public function test_premium_course_is_shared_with_membership_access_not_a_zero_price(): void
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $category = Category::create([
            'name' => 'Kursus Premium Uji',
            'slug' => 'kursus-premium-uji',
            'is_active' => true,
        ]);
        $course = Course::create([
            'category_id' => $category->id,
            'instructor_id' => $instructor->id,
            'title' => 'Kursus Premium Publik',
            'slug' => 'kursus-premium-publik',
            'description' => 'Kursus premium yang dapat dilihat pengunjung.',
            'level' => 'menengah',
            'is_premium' => true,
            'price' => 0,
            'status' => 'published',
            'duration_minutes' => 30,
        ]);

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Kursus Premium')
            ->assertSee('Akses termasuk dalam paket langganan Premium')
            ->assertSee('Daftar untuk akses Premium')
            ->assertDontSee('Rp0');

        $this->get(route('courses.index', ['access' => 'premium']))
            ->assertOk()
            ->assertSee('Kursus Premium Publik')
            ->assertSee('Termasuk paket Premium');
    }
}
