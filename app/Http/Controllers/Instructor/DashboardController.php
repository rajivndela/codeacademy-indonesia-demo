<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $instructorId = request()->user()->id;
        $courses = Course::where('instructor_id', $instructorId)
            ->with('category')
            ->withCount('enrollments')
            ->latest()
            ->take(5)
            ->get();

        return view('instructor.dashboard', [
            'courses' => $courses,
            'totalCourses' => Course::where('instructor_id', $instructorId)->count(),
            'publishedCourses' => Course::where('instructor_id', $instructorId)
                ->where('status', 'published')
                ->count(),
            'totalStudents' => Enrollment::whereHas('course', fn ($query) =>
                $query->where('instructor_id', $instructorId))
                ->distinct()
                ->count('user_id'),
        ]);
    }
}
