<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class EnrollmentController extends Controller
{
    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->status === 'published', 404);
        abort_if($course->is_premium && ! $request->user()->hasActivePremium(), 402, 'Kursus premium memerlukan langganan aktif.');

        Enrollment::firstOrCreate([
            'user_id' => $request->user()->id,
            'course_id' => $course->id,
        ], [
            'enrolled_at' => now(),
        ]);

        return back()->with('success', 'Anda berhasil mendaftar kursus.');
    }
}
