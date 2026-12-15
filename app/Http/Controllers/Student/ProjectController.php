<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();
        $projects = Project::query()
            ->where('status', 'published')
            ->whereHas('course.enrollments', fn ($query) => $query->where('user_id', $student->id))
            ->when(
                ! $student->hasActivePremium(),
                fn ($query) => $query->whereHas('course', fn ($course) => $course->where('is_premium', false)),
            )
            ->with([
                'course.category',
                'submissions' => fn ($query) => $query->where('user_id', $student->id),
            ])
            ->latest()
            ->paginate(12);

        return view('student.projects.index', compact('projects'));
    }

    public function submit(Request $request, Course $course, Project $project): RedirectResponse
    {
        $this->ensureCanAccess($request, $course, $project);

        $data = $request->validate([
            'answer' => ['nullable', 'string', 'max:20000'],
            'project_url' => ['nullable', 'url', 'max:2048'],
            'file' => ['nullable', 'file', 'max:10240', 'mimetypes:application/pdf,application/zip,application/x-zip-compressed,text/plain,image/jpeg,image/png'],
        ]);

        $submission = $project->submissions()->where('user_id', $request->user()->id)->first();
        if (blank($data['answer'] ?? null) && blank($data['project_url'] ?? null)
            && ! $request->hasFile('file') && blank($submission?->file_path)) {
            return back()
                ->withErrors(['answer' => 'Tambahkan deskripsi, tautan proyek, atau lampiran sebelum mengumpulkan.'])
                ->withInput();
        }

        $oldPath = $submission?->file_path;
        $newPath = null;
        if ($request->hasFile('file')) {
            $newPath = $request->file('file')->store(
                'project-submissions/'.$project->id.'/'.$request->user()->id,
                'local',
            );
            if (! $newPath) {
                throw new \RuntimeException('File pengumpulan proyek gagal disimpan.');
            }
        }

        $updates = [
            'submitted_at' => now(),
            'score' => null,
            'feedback' => null,
            'reviewed_at' => null,
        ];
        if (array_key_exists('answer', $data)) {
            $updates['answer'] = $data['answer'];
        }
        if (array_key_exists('project_url', $data)) {
            $updates['project_url'] = $data['project_url'];
        }
        if ($newPath) {
            $updates['file_path'] = $newPath;
        }

        $project->submissions()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $updates,
        );

        if ($newPath && $oldPath && $oldPath !== $newPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return back()->with('success', 'Proyek berhasil dikumpulkan.');
    }

    public function download(Request $request, Course $course, Project $project): StreamedResponse
    {
        $this->ensureCanAccess($request, $course, $project);

        $submission = $project->submissions()
            ->where('user_id', $request->user()->id)
            ->firstOrFail();
        abort_unless($submission->file_path && Storage::disk('local')->exists($submission->file_path), 404);

        $extension = pathinfo($submission->file_path, PATHINFO_EXTENSION);

        return Storage::disk('local')->download(
            $submission->file_path,
            'project-submission-'.$submission->id.($extension ? '.'.$extension : ''),
        );
    }

    private function ensureCanAccess(Request $request, Course $course, Project $project): void
    {
        abort_unless($project->course_id === $course->id && $project->status === 'published', 404);
        abort_unless(
            $request->user()->enrollments()->where('course_id', $course->id)->exists(),
            403,
        );
        abort_if($course->is_premium && ! $request->user()->hasActivePremium(), 402);
    }
}
