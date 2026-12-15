<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use App\Models\User;

class CourseCompletionService
{
    public function sync(User $student, Course $course): void
    {
        $lessons = $course->modules()
            ->with('lessons')
            ->get()
            ->flatMap->lessons;
        $lessonIds = $lessons->pluck('id');
        $lessonsComplete = $lessonIds->isNotEmpty()
            && LessonProgress::where('user_id', $student->id)
                ->whereIn('lesson_id', $lessonIds)
                ->where('is_completed', true)
                ->count() === $lessonIds->count();

        $requiredExamIds = $course->quizzes()
            ->where('type', 'exam')
            ->pluck('id');
        $examsComplete = $requiredExamIds->isEmpty()
            || QuizAttempt::where('user_id', $student->id)
                ->whereIn('quiz_id', $requiredExamIds)
                ->where('passed', true)
                ->distinct()
                ->count('quiz_id') === $requiredExamIds->count();

        $enrollment = Enrollment::where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->first();

        if (! $enrollment) {
            return;
        }

        if ($lessonsComplete && $examsComplete) {
            if (! $enrollment->completed_at) {
                $enrollment->update(['completed_at' => now()]);
            }

            return;
        }

        if ($enrollment->completed_at) {
            $enrollment->update(['completed_at' => null]);
        }
    }
}
