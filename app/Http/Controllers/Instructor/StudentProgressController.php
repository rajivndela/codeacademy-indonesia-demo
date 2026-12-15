<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentProgressController extends Controller
{
    public function index(Course $course): View
    {
        abort_unless($course->instructor_id === request()->user()->id,403);
        $students = User::whereHas('enrollments', fn ($q) => $q->where('course_id',$course->id))
            ->with(['enrollments' => fn ($q) => $q->where('course_id',$course->id)])
            ->paginate(20);
        return view('instructor.students.index', compact('course','students'));
    }
}
