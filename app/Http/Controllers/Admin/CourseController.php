<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.courses.index', [
            'courses' => Course::with(['category', 'instructor'])->latest()->paginate(12),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.courses.form', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'instructors' => User::whereHas('role', fn ($q) => $q->where('name', 'instruktur'))->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'instructor_id' => ['required', 'exists:users,id'],
            'title' => ['required', 'string', 'max:150', 'unique:courses,title'],
            'description' => ['required', 'string', 'max:5000'],
            'level' => ['required', 'in:pemula,menengah,lanjut'],
            'is_premium' => ['nullable', 'boolean'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,published,archived'],
            'duration_minutes' => ['required', 'integer', 'min:0'],
        ]);
        $data['slug'] = Str::slug($data['title']);
        $data['is_premium'] = $request->boolean('is_premium');
        Course::create($data);
        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course): RedirectResponse
    {
        return redirect()->route('admin.courses.edit', $course);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course): View
    {
        return view('admin.courses.form', [
            'course' => $course,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'instructors' => User::whereHas('role', fn ($q) => $q->where('name', 'instruktur'))->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'instructor_id' => ['required', 'exists:users,id'],
            'title' => ['required', 'string', 'max:150', 'unique:courses,title,' . $course->id],
            'description' => ['required', 'string', 'max:5000'],
            'level' => ['required', 'in:pemula,menengah,lanjut'],
            'is_premium' => ['nullable', 'boolean'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,published,archived'],
            'duration_minutes' => ['required', 'integer', 'min:0'],
        ]);
        $data['slug'] = Str::slug($data['title']);
        $data['is_premium'] = $request->boolean('is_premium');
        $course->update($data);
        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();
        return back()->with('success', 'Kursus berhasil dihapus.');
    }
}
