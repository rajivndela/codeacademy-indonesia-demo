<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ModuleController extends Controller
{
    public function index(Course $course): View
    {
        $this->authorizeCourse(request(), $course);

        return view('instructor.modules.index', [
            'course' => $course,
            'modules' => $course->modules()->withCount('lessons')->orderBy('sort_order')->get(),
            'routePrefix' => $this->routePrefix(request()),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        $data = $request->validate([
            'title' => ['required','string','max:150'],
            'description' => ['nullable','string','max:3000'],
            'sort_order' => ['required','integer','min:0','max:1000'],
        ]);
        $course->modules()->create($data);
        return back()->with('success','Modul berhasil ditambahkan.');
    }

    public function update(Request $request, Course $course, Module $module): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        abort_unless($module->course_id === $course->id, 404);

        $module->update($request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:1000'],
        ]));

        return back()->with('success', 'Modul berhasil diperbarui.');
    }

    public function destroy(Request $request, Course $course, Module $module): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        abort_unless($module->course_id === $course->id,404);
        $module->delete();
        return back()->with('success','Modul berhasil dihapus.');
    }

    private function authorizeCourse(Request $request, Course $course): void
    {
        abort_unless(
            $request->user()->hasRole('administrator')
                || $course->instructor_id === $request->user()->id,
            403,
        );
    }

    private function routePrefix(Request $request): string
    {
        return $request->user()->hasRole('administrator') ? 'admin' : 'instructor';
    }
}
