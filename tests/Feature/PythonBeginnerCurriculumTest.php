<?php

namespace Tests\Feature;

use App\Models\Course;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\FullCurriculaSeeder;
use Database\Seeders\PythonBeginnerCurriculumSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PythonBeginnerCurriculumTest extends TestCase
{
    use RefreshDatabase;

    public function test_python_beginner_path_has_ten_idempotently_seeded_lessons_with_practical_content(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(FullCurriculaSeeder::class);
        $this->seed(PythonBeginnerCurriculumSeeder::class);

        $course = Course::query()
            ->where('slug', 'python-programming-pemula')
            ->with(['modules.lessons.exercises', 'quizzes.questions.options'])
            ->firstOrFail();

        $lessons = $course->modules->flatMap->lessons;
        $this->assertCount(10, $lessons);
        $this->assertSame(10, $lessons->pluck('slug')->unique()->count());
        $addedLessons = $course->modules
            ->where('sort_order', '>=', 4)
            ->flatMap
            ->lessons;
        $this->assertCount(7, $addedLessons);
        $this->assertSame(10, $course->quizzes->firstWhere('title', 'Kuis praktik Python Programming - pemula')?->questions->count());
        $this->assertSame(10, $lessons->flatMap->exercises->count());

        foreach ($addedLessons as $lesson) {
            $exercise = $lesson->exercises->first();
            $this->assertNotNull($exercise?->solution);
            $this->assertStringContainsString('```python', $lesson->content);
            $this->assertStringContainsString('docs.python.org', $lesson->content);
        }

        $this->assertDatabaseCount('lessons', 236);
        $this->assertDatabaseCount('exercises', 236);
    }
}
