<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\FullCurriculaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpandedCurriculaSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_categories_have_three_levels_with_lessons_quizzes_and_interactive_exercises(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(FullCurriculaSeeder::class);
        $this->seed(FullCurriculaSeeder::class);

        $this->assertDatabaseCount('categories', 20);
        $this->assertDatabaseCount('courses', 60);
        $this->assertDatabaseCount('course_modules', 236);
        $this->assertDatabaseCount('lessons', 236);
        $this->assertDatabaseCount('exercises', 236);
        $this->assertDatabaseCount('assignments', 60);
        $this->assertSame(20, Course::query()->where('level', 'pemula')->where('status', 'published')->where('is_premium', false)->count());
        $this->assertSame(40, Course::query()->whereIn('level', ['menengah', 'lanjut'])->where('status', 'published')->where('is_premium', true)->count());
        $this->assertSame(20, Quiz::query()->where('type', 'exam')->count());
        foreach (Quiz::query()->where('type', 'exam')->get() as $exam) {
            $this->assertSame(20, $exam->questions()->count(), "Ujian {$exam->title} harus memiliki 20 soal.");
        }

        foreach (Category::all() as $category) {
            $this->assertSame(
                ['lanjut', 'menengah', 'pemula'],
                Course::where('category_id', $category->id)
                    ->orderBy('level')
                    ->pluck('level')
                    ->sort()
                    ->values()
                    ->all(),
                "Kategori {$category->name} harus mempunyai tiga level.",
            );
        }

        $this->assertSame(
            0,
            Lesson::whereDoesntHave('exercises')->count(),
            'Setiap pelajaran pada kurikulum yang di-seed harus mempunyai latihan interaktif.',
        );

        $advancedReact = Course::where('slug', 'react-fundamentals-lanjut')
            ->with('modules.lessons.exercises')
            ->firstOrFail();
        $this->assertSame(3, $advancedReact->modules->count());
        $this->assertSame(
            3,
            $advancedReact->modules->flatMap->lessons->filter(
                fn ($lesson) => $lesson->exercises->isNotEmpty(),
            )->count(),
        );
        $this->assertDatabaseHas('quizzes', [
            'course_id' => $advancedReact->id,
            'type' => 'quiz',
        ]);
        $this->assertDatabaseHas('assignments', [
            'course_id' => $advancedReact->id,
            'max_score' => 100,
        ]);
    }
}
