<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('instructor.courses.index', [
            'courses' => Course::where('instructor_id', request()->user()->id)->withCount('enrollments')->latest()->paginate(12),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('instructor.courses.form', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCourse($request);
        $data['slug'] = Str::slug($data['title']);
        $data['instructor_id'] = $request->user()->id;
        $data['is_premium'] = $request->boolean('is_premium');
        Course::create($data);

        return redirect()->route('instructor.courses.index')->with('success', 'Kursus berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course): RedirectResponse
    {
        abort_unless($course->instructor_id === request()->user()->id, 403);

        return redirect()->route('instructor.courses.edit', $course);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course): View
    {
        abort_unless($course->instructor_id === request()->user()->id, 403);

        return view('instructor.courses.form', [
            'course' => $course,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->instructor_id === $request->user()->id, 403);
        $data = $this->validateCourse($request, $course->id);
        $data['slug'] = Str::slug($data['title']);
        $data['is_premium'] = $request->boolean('is_premium');
        $course->update($data);

        return redirect()->route('instructor.courses.index')->with('success', 'Kursus berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course): RedirectResponse
    {
        abort_unless($course->instructor_id === request()->user()->id, 403);
        $course->delete();

        return back()->with('success', 'Kursus berhasil dihapus.');
    }

    private function validateCourse(Request $request, ?int $courseId = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150', 'unique:courses,title'.($courseId ? ','.$courseId : '')],
            'description' => ['required', 'string', 'max:5000'],
            'level' => ['required', 'in:pemula,menengah,lanjut'],
            'is_premium' => ['nullable', 'boolean'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,published,archived'],
            'duration_minutes' => ['required', 'integer', 'min:0'],
        ]);
    }
}
