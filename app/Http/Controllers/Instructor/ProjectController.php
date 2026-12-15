<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Project;
use App\Models\ProjectSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProjectController extends Controller
{
    public function index(Course $course, Request $request): View
    {
        $this->authorizeCourse($request, $course);

        return view('instructor.projects.index', [
            'course' => $course,
            'projects' => $course->projects()->withCount('submissions')->latest()->get(),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        $course->projects()->create($this->validatedProject($request) + [
            'created_by' => $request->user()->id,
        ]);

        return redirect($this->managementUrl($request, $course))
            ->with('success', 'Proyek berhasil dibuat.');
    }

    public function update(Request $request, Course $course, Project $project): RedirectResponse
    {
        $this->authorizeProject($request, $course, $project);
        $project->update($this->validatedProject($request));

        return redirect($this->managementUrl($request, $course))
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Request $request, Course $course, Project $project): RedirectResponse
    {
        $this->authorizeProject($request, $course, $project);
        $project->delete();

        return redirect($this->managementUrl($request, $course))
            ->with('success', 'Proyek diarsipkan.');
    }

    public function submissions(Request $request, Course $course, Project $project): View
    {
        $this->authorizeProject($request, $course, $project);

        return view('instructor.projects.submissions', [
            'course' => $course,
            'project' => $project,
            'submissions' => $project->submissions()
                ->with('user')
                ->latest('submitted_at')
                ->paginate(20),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function downloadSubmission(
        Request $request,
        Course $course,
        Project $project,
        ProjectSubmission $submission,
    ): StreamedResponse {
        $this->authorizeProject($request, $course, $project);
        abort_unless($submission->project_id === $project->id, 404);
        abort_unless($submission->file_path && Storage::disk('local')->exists($submission->file_path), 404);

        $extension = pathinfo($submission->file_path, PATHINFO_EXTENSION);

        return Storage::disk('local')->download(
            $submission->file_path,
            'project-submission-'.$submission->id.($extension ? '.'.$extension : ''),
        );
    }

    public function grade(
        Request $request,
        Course $course,
        Project $project,
        ProjectSubmission $submission,
    ): RedirectResponse {
        $this->authorizeProject($request, $course, $project);
        abort_unless($submission->project_id === $project->id, 404);

        $data = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:'.$project->max_score],
            'feedback' => ['required', 'string', 'max:5000'],
        ]);

        $submission->update($data + ['reviewed_at' => now()]);

        return back()->with('success', 'Nilai dan umpan balik proyek berhasil disimpan.');
    }

    private function validatedProject(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'objective' => ['required', 'string', 'max:2000'],
            'description' => ['required', 'string', 'max:5000'],
            'requirements' => ['required', 'string', 'max:5000'],
            'instructions' => ['required', 'string', 'max:12000'],
            'tools' => ['nullable', 'string', 'max:2000'],
            'starter_files' => ['nullable', 'string', 'max:12000'],
            'rubric' => ['required', 'string', 'max:5000'],
            'due_at' => ['nullable', 'date'],
            'max_score' => ['required', 'integer', 'min:1', 'max:1000'],
            'status' => ['required', 'in:draft,published'],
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

    private function authorizeProject(Request $request, Course $course, Project $project): void
    {
        $this->authorizeCourse($request, $course);
        abort_unless($project->course_id === $course->id, 404);
    }

    private function routePrefix(Request $request): string
    {
        return $request->user()->hasRole('administrator') ? 'admin.projects' : 'instructor.projects';
    }

    private function managementUrl(Request $request, Course $course): string
    {
        $route = $request->user()->hasRole('administrator')
            ? 'admin.projects.manage'
            : 'instructor.projects.index';

        return route($route, $course);
    }
}
