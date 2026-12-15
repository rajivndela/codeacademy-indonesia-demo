<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::query()
            ->with(['category', 'instructor'])
            ->withCount('enrollments')
            ->where('status', 'published')
            ->when($request->filled('search'), fn ($q) =>
                $q->where('title', 'like', '%' . $request->string('search') . '%'))
            ->when($request->filled('category'), fn ($q) =>
                $q->where('category_id', $request->integer('category')))
            ->when($request->filled('level'), fn ($q) =>
                $q->where('level', $request->string('level')))
            ->when(in_array($request->query('access'), ['free', 'premium'], true), fn ($q) =>
                $q->where('is_premium', $request->query('access') === 'premium'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('public.courses.index', [
            'courses' => $courses,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function show(Request $request, Course $course): View
    {
        abort_unless($course->status === 'published', 404);
        $course->load(['category', 'instructor', 'modules.lessons', 'reviews.user', 'quizzes']);
        $course->loadCount('enrollments');
        $course->loadAvg('reviews', 'rating');
        $courseLessons = $course->modules->flatMap->lessons;
        $user = $request->user();
        $isStudent = $user?->hasRole('siswa') ?? false;
        $isEnrolled = $isStudent && $user->enrollments()->where('course_id', $course->id)->exists();
        $studentReview = $isEnrolled
            ? $course->reviews->firstWhere('user_id', $user->id)
            : null;
        $canAccessCourse = $isStudent && (! $course->is_premium || $user->hasActivePremium());
        $completedLessonIds = collect();
        $completedLessonCount = 0;
        $nextLesson = null;
        $certificateReady = false;
        $pendingExams = collect();

        if ($isEnrolled) {
            $completedLessonIds = LessonProgress::where('user_id', $user->id)
                ->whereIn('lesson_id', $courseLessons->pluck('id'))
                ->where('is_completed', true)
                ->pluck('lesson_id')
                ->flip();
            $completedLessonCount = $courseLessons
                ->filter(fn ($lesson) => $completedLessonIds->has($lesson->id))
                ->count();
            $nextLesson = $courseLessons->first(fn ($lesson) => ! $completedLessonIds->has($lesson->id));

            $requiredExamIds = $course->quizzes->where('type', 'exam')->pluck('id');
            $passedExamIds = $requiredExamIds->isEmpty()
                ? collect()
                : QuizAttempt::where('user_id', $user->id)
                    ->whereIn('quiz_id', $requiredExamIds)
                    ->where('passed', true)
                    ->distinct()
                    ->pluck('quiz_id');
            $pendingExams = $course->quizzes
                ->where('type', 'exam')
                ->whereIn('id', $requiredExamIds->diff($passedExamIds))
                ->values();
            $certificateReady = $courseLessons->isNotEmpty()
                && $completedLessonCount === $courseLessons->count()
                && $requiredExamIds->diff($passedExamIds)->isEmpty();
        }

        $progressPercentage = $courseLessons->isNotEmpty()
            ? (int) round($completedLessonCount / $courseLessons->count() * 100)
            : 0;

        return view('public.courses.show', compact(
            'course',
            'studentReview',
            'courseLessons',
            'completedLessonIds',
            'isStudent',
            'isEnrolled',
            'canAccessCourse',
            'completedLessonCount',
            'progressPercentage',
            'nextLesson',
            'certificateReady',
            'pendingExams',
        ));
    }
}
