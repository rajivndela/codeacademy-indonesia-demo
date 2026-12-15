<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentController extends Controller
{
    public function mine(Request $request): View
    {
        $student = $request->user();
        $assignments = Assignment::query()
            ->whereHas('course.enrollments', fn ($query) => $query->where('user_id', $student->id))
            ->when(
                ! $student->hasActivePremium(),
                fn ($query) => $query->whereHas('course', fn ($course) => $course->where('is_premium', false)),
            )
            ->with([
                'course',
                'submissions' => fn ($query) => $query->where('user_id', $student->id),
            ])
            ->latest()
            ->get();

        return view('student.assignments.index', [
            'course' => null,
            'assignments' => $assignments,
        ]);
    }

    public function index(Course $course): View
    {
        $this->ensureEnrolled(request(), $course);

        return view('student.assignments.index', [
            'course' => $course,
            'assignments' => $course->assignments()
                ->with(['submissions' => fn ($query) => $query->where('user_id', request()->user()->id)])
                ->latest()
                ->get(),
        ]);
    }

    public function submit(Request $request, Course $course, Assignment $assignment): RedirectResponse
    {
        $this->ensureEnrolled($request, $course);
        abort_unless($assignment->course_id === $course->id, 404);

        $data = $request->validate([
            'answer' => ['nullable', 'string', 'max:10000'],
            'file' => ['nullable', 'file', 'max:10240', 'mimetypes:application/pdf,application/zip,text/plain,image/jpeg,image/png'],
        ]);

        $submission = $assignment->submissions()
            ->where('user_id', $request->user()->id)
            ->first();

        if (blank($data['answer'] ?? null) && ! $request->hasFile('file') && blank($submission?->file_path)) {
            return back()
                ->withErrors(['answer' => 'Isi jawaban atau lampirkan file sebelum mengumpulkan tugas.'])
                ->withInput();
        }

        $oldPath = $submission?->file_path;
        $newPath = null;
        if ($request->hasFile('file')) {
            $newPath = $request->file('file')->store(
                'assignment-submissions/'.$assignment->id.'/'.$request->user()->id,
                'local',
            );
            if (! $newPath) {
                throw new \RuntimeException('File pengumpulan tugas gagal disimpan.');
            }
        }

        $updates = [
            'submitted_at' => now(),
            'score' => null,
            'feedback' => null,
        ];
        if (array_key_exists('answer', $data)) {
            $updates['answer'] = $data['answer'];
        }
        if ($newPath) {
            $updates['file_path'] = $newPath;
        }

        $submission = $assignment->submissions()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $updates,
        );

        if ($newPath && $oldPath && $oldPath !== $newPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return back()->with('success', 'Tugas berhasil dikumpulkan.');
    }

    public function download(Request $request, Course $course, Assignment $assignment): StreamedResponse
    {
        $this->ensureEnrolled($request, $course);
        abort_unless($assignment->course_id === $course->id, 404);

        $submission = $assignment->submissions()
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return $this->downloadFile($submission->file_path, $submission->id);
    }

    private function ensureEnrolled(Request $request, Course $course): void
    {
        abort_unless(
            $request->user()->enrollments()->where('course_id', $course->id)->exists()
                && (! $course->is_premium || $request->user()->hasActivePremium()),
            $course->is_premium ? 402 : 403,
        );
    }

    private function downloadFile(?string $path, int $submissionId): StreamedResponse
    {
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $filename = 'assignment-submission-'.$submissionId.($extension ? '.'.$extension : '');

        return Storage::disk('local')->download($path, $filename);
    }
}
