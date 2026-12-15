<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinalExamSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_core_categories_receive_distinct_twenty_question_final_exams_idempotently(): void
    {
        $this->seed(\Database\Seeders\CurriculumCategoriesSeeder::class);
        $instructorRole = Role::create(['name' => 'instruktur']);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);
        $coreSlugs = [
            'html-fundamental',
            'css-mastery',
            'javascript-programming',
            'php-programming',
            'mysql-database',
            'laravel-framework',
        ];

        foreach (Category::query()->whereNotIn('slug', $coreSlugs)->get() as $category) {
            Course::create([
                'category_id' => $category->id,
                'instructor_id' => $instructor->id,
                'title' => $category->name.' Pemula',
                'slug' => $category->slug.'-pemula',
                'description' => 'Materi pemula '.$category->name,
                'level' => 'pemula',
                'is_premium' => false,
                'price' => 0,
                'status' => 'published',
                'duration_minutes' => 120,
            ]);
        }

        $this->seed(\Database\Seeders\CurriculumFinalExamSeeder::class);

        $this->assertSame(14, Quiz::query()->where('type', 'exam')->count());
        $this->assertSame(280, Question::query()
            ->whereHas('quiz', fn ($query) => $query->where('type', 'exam'))
            ->count());
        foreach (Quiz::query()->where('type', 'exam')->get() as $exam) {
            $this->assertSame(20, $exam->questions()->count());
            $this->assertSame(20, $exam->questions()->whereHas('options', fn ($query) => $query->where('is_correct', true))->count());
        }

        $this->seed(\Database\Seeders\CurriculumFinalExamSeeder::class);

        $this->assertSame(14, Quiz::query()->where('type', 'exam')->count());
        $this->assertSame(280, Question::query()
            ->whereHas('quiz', fn ($query) => $query->where('type', 'exam'))
            ->count());
    }
}
