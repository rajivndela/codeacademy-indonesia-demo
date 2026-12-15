<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentController extends Controller
{
    public function index(Request $request, Course $course): View
    {
        $this->authorizeCourse($request, $course);

        return view('instructor.assignments.index', [
            'course' => $course,
            'assignments' => $course->assignments()->withCount('submissions')->latest()->get(),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        $data = $this->validated($request);
        $course->assignments()->create($data + ['created_by' => $request->user()->id]);
        return back()->with('success','Tugas berhasil dibuat.');
    }

    public function update(Request $request, Course $course, Assignment $assignment): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        abort_unless($assignment->course_id === $course->id, 404);

        if ($assignment->submissions()->exists()) {
            return back()->with('error', 'Tugas tidak dapat diubah setelah siswa mengirim pengumpulan.');
        }

        $assignment->update($this->validated($request));

        return back()->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Request $request, Course $course, Assignment $assignment): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        abort_unless($assignment->course_id === $course->id, 404);

        if ($assignment->submissions()->exists()) {
            return back()->with('error', 'Tugas tidak dapat dihapus karena memiliki pengumpulan siswa.');
        }

        $assignment->delete();

        return back()->with('success', 'Tugas berhasil dihapus.');
    }

    public function submissions(Request $request, Course $course, Assignment $assignment): View
    {
        $this->authorizeCourse($request, $course);
        abort_unless($assignment->course_id === $course->id, 404);

        return view('instructor.assignments.submissions', [
            'course' => $course,
            'assignment' => $assignment,
            'submissions' => $assignment->submissions()->with('user')->latest('submitted_at')->paginate(20),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function downloadSubmission(Request $request, Course $course, Assignment $assignment, string $submission): StreamedResponse
    {
        $this->authorizeCourse($request, $course);
        abort_unless($assignment->course_id === $course->id, 404);

        $item = $assignment->submissions()->findOrFail($submission);
        abort_unless($item->file_path && Storage::disk('local')->exists($item->file_path), 404);

        $extension = pathinfo($item->file_path, PATHINFO_EXTENSION);
        $filename = 'assignment-submission-'.$item->id.($extension ? '.'.$extension : '');

        return Storage::disk('local')->download($item->file_path, $filename);
    }

    public function grade(Request $request, Course $course, Assignment $assignment, string $submission): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        abort_unless($assignment->course_id === $course->id,404);
        $item = $assignment->submissions()->findOrFail($submission);
        $data = $request->validate([
            'score' => ['required','integer','min:0','max:' . $assignment->max_score],
            'feedback' => ['nullable','string','max:3000'],
        ]);
        $item->update($data);
        return back()->with('success','Nilai tugas berhasil disimpan.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'due_at' => ['nullable', 'date'],
            'max_score' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);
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
        return $request->user()->hasRole('administrator') ? 'admin.assignments' : 'instructor.assignments';
    }
}
