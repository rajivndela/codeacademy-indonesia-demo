<?php

namespace Tests\Feature;

use App\Models\Course;
use Database\Seeders\BootstrapBeginnerCurriculumSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\FullCurriculaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BootstrapBeginnerCurriculumTest extends TestCase
{
    use RefreshDatabase;

    public function test_bootstrap_beginner_path_has_ten_idempotently_seeded_lessons_and_working_examples(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(FullCurriculaSeeder::class);
        $this->seed(BootstrapBeginnerCurriculumSeeder::class);

        $course = Course::query()
            ->where('slug', 'bootstrap-5-pemula')
            ->with(['modules.lessons.exercises', 'quizzes.questions.options'])
            ->firstOrFail();

        $lessons = $course->modules->flatMap->lessons;
        $addedLessons = $course->modules
            ->where('sort_order', '>=', 4)
            ->flatMap
            ->lessons;

        $this->assertCount(10, $lessons);
        $this->assertCount(7, $addedLessons);
        $this->assertSame(10, $lessons->pluck('slug')->unique()->count());
        $this->assertSame(10, $lessons->flatMap->exercises->count());
        $this->assertSame(10, $course->quizzes->firstWhere('title', 'Kuis praktik Bootstrap 5 - pemula')?->questions->count());
        $this->assertStringContainsString('10 bab', $course->description);

        foreach ($addedLessons as $lesson) {
            $exercise = $lesson->exercises->first();
            $this->assertNotNull($exercise?->solution);
            $this->assertStringContainsString('```html', $lesson->content);
            $this->assertStringContainsString('getbootstrap.com/docs/5.3', $lesson->content);
            $this->assertStringContainsString('cdn.jsdelivr.net/npm/bootstrap@5.3.3', $exercise->solution);
        }

        $this->assertDatabaseCount('lessons', 236);
        $this->assertDatabaseCount('exercises', 236);
    }
}
