<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CourseReviewController extends Controller
{
    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->status === 'published', 404);
        abort_unless(
            $request->user()->enrollments()->where('course_id', $course->id)->exists(),
            403,
            'Daftar kursus terlebih dahulu untuk memberi ulasan.',
        );

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $course->reviews()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $data,
        );

        return back()->with('success', 'Ulasan kursus berhasil disimpan.');
    }
}
