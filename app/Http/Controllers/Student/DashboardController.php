<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\LessonProgress;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = request()->user();
        $enrollments = $user->enrollments()
            ->with(['course.category', 'course.modules.lessons'])
            ->latest()
            ->take(6)
            ->get();
        $lessonIds = $enrollments
            ->flatMap(fn ($enrollment) => $enrollment->course->modules->flatMap->lessons->pluck('id'))
            ->unique();
        $completedLessonIds = LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', $lessonIds)
            ->where('is_completed', true)
            ->pluck('lesson_id')
            ->flip();

        $recommendations = Course::where('status', 'published')
            ->whereNotIn('id', $user->enrollments()->select('course_id'))
            ->with('category')
            ->latest()
            ->take(4)
            ->get();
        $hasPremiumAccess = $user->hasActivePremium();
        $unfinishedEnrollments = $user->enrollments()
            ->whereNull('completed_at')
            ->whereHas('course', function ($query) use ($hasPremiumAccess) {
                $query->where('is_premium', false);
                if ($hasPremiumAccess) {
                    $query->orWhere('is_premium', true);
                }
            })
            ->count();

        return view('student.dashboard', [
            'enrollments' => $enrollments,
            'recommendations' => $recommendations,
            'completedLessonIds' => $completedLessonIds,
            'hasPremiumAccess' => $hasPremiumAccess,
            'totalEnrollments' => $user->enrollments()->count(),
            'unfinishedEnrollments' => $unfinishedEnrollments,
            'totalCertificates' => Certificate::where('user_id', $user->id)->count(),
        ]);
    }
}
