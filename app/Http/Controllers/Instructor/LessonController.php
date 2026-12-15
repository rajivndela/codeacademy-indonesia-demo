<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class LessonController extends Controller
{
    public function index(Course $course): View
    {
        $this->authorizeCourse(request(), $course);
        $course->load(['modules.lessons.attachments']);
        return view('instructor.lessons.index', [
            'course' => $course,
            'routePrefix' => $this->routePrefix(request()),
        ]);
    }

    public function create(Course $course): View
    {
        $this->authorizeCourse(request(), $course);
        $course->load('modules');
        return view('instructor.lessons.form', [
            'course' => $course,
            'routePrefix' => $this->routePrefix(request()),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        $data = $request->validate([
            'course_module_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:150'],
            'content' => ['nullable', 'string', 'max:30000'],
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/ogg', 'max:102400'],
            'video_title' => ['required_with:video', 'nullable', 'string', 'max:150'],
            'video_description' => ['nullable', 'string', 'max:2000'],
            'video_duration_seconds' => ['required_with:video', 'nullable', 'integer', 'min:1', 'max:21600'],
            'video_thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'duration_minutes' => ['required', 'integer', 'min:0'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_free' => ['nullable', 'boolean'],
            'attachments.*' => ['nullable', 'file', 'max:10240', 'mimetypes:image/jpeg,image/png,application/pdf,text/plain,application/zip'],
        ]);
        abort_unless(
            $course->modules()->whereKey($data['course_module_id'])->exists(),
            422,
            'Modul tidak termasuk dalam kursus ini.',
        );

        $lesson = Lesson::create([
            'course_module_id' => $data['course_module_id'],
            'title' => $data['title'],
            'slug' => Str::slug($data['title']),
            'content' => $data['content'] ?? null,
            'video_url' => null,
            'duration_minutes' => $data['duration_minutes'],
            'sort_order' => $data['sort_order'],
            'is_free' => $request->boolean('is_free'),
        ]);

        if ($request->hasFile('video')) {
            $this->storeVideo($request, $course, $lesson, $data);
        }

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('lesson-attachments/' . $lesson->id, 'public');
                LessonAttachment::create([
                    'lesson_id' => $lesson->id,
                    'name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                    'size' => $file->getSize() ?: 0,
                ]);
            }
        }

        return redirect()->route($this->routePrefix($request).'.lessons.index', $course)
            ->with('success', 'Pelajaran berhasil ditambahkan.');
    }

    public function edit(Course $course, Lesson $lesson): View
    {
        $this->authorizeCourse(request(), $course);
        abort_unless($lesson->module->course_id === $course->id, 404);
        $course->load('modules');
        $lesson->load(['attachments', 'videos']);
        return view('instructor.lessons.form', [
            'course' => $course,
            'lesson' => $lesson,
            'routePrefix' => $this->routePrefix(request()),
        ]);
    }

    public function update(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        abort_unless($lesson->module->course_id === $course->id, 404);
        $data = $request->validate([
            'course_module_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:150'],
            'content' => ['nullable', 'string', 'max:30000'],
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/ogg', 'max:102400'],
            'video_title' => ['required_with:video', 'nullable', 'string', 'max:150'],
            'video_description' => ['nullable', 'string', 'max:2000'],
            'video_duration_seconds' => ['required_with:video', 'nullable', 'integer', 'min:1', 'max:21600'],
            'video_thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'duration_minutes' => ['required', 'integer', 'min:0'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_free' => ['nullable', 'boolean'],
        ]);
        abort_unless($course->modules()->whereKey($data['course_module_id'])->exists(), 422);

        $lesson->update([
            'course_module_id' => $data['course_module_id'],
            'title' => $data['title'],
            'slug' => Str::slug($data['title']),
            'content' => $data['content'] ?? null,
            'duration_minutes' => $data['duration_minutes'],
            'sort_order' => $data['sort_order'],
            'is_free' => $request->boolean('is_free'),
        ]);

        if ($request->hasFile('video')) {
            $this->storeVideo($request, $course, $lesson, $data);
        }

        return redirect()->route($this->routePrefix($request).'.lessons.index', $course)
            ->with('success', 'Pelajaran berhasil diperbarui.');
    }

    public function destroy(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        abort_unless($lesson->module->course_id === $course->id, 404);
        if ($lesson->video_url) {
            Storage::disk('public')->delete($lesson->video_url);
        }
        foreach ($lesson->videos as $video) {
            Storage::disk('local')->delete(array_filter([$video->file_path, $video->thumbnail_path]));
        }
        $lesson->delete();
        return back()->with('success', 'Pelajaran berhasil dihapus.');
    }

    public function destroyVideo(Request $request, Course $course, Lesson $lesson, \App\Models\LessonVideo $video): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        abort_unless($lesson->module->course_id === $course->id && $video->lesson_id === $lesson->id, 404);

        Storage::disk('local')->delete(array_filter([$video->file_path, $video->thumbnail_path]));
        $video->delete();

        return back()->with('success', 'Video pelajaran berhasil dihapus.');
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

    /**
     * @param array<string, mixed> $data
     */
    private function storeVideo(Request $request, Course $course, Lesson $lesson, array $data): void
    {
        $videoPath = $request->file('video')->store('course-videos/'.$course->id.'/'.$lesson->id, 'local');
        if (! $videoPath) {
            throw new \RuntimeException('Video gagal disimpan ke penyimpanan privat.');
        }

        $thumbnailPath = null;
        if ($request->hasFile('video_thumbnail')) {
            $thumbnailPath = $request->file('video_thumbnail')->store(
                'course-video-thumbnails/'.$course->id.'/'.$lesson->id,
                'local',
            );
            if (! $thumbnailPath) {
                Storage::disk('local')->delete($videoPath);
                throw new \RuntimeException('Thumbnail video gagal disimpan ke penyimpanan privat.');
            }
        }

        try {
            DB::transaction(function () use ($request, $lesson, $data, $videoPath, $thumbnailPath): void {
                $lesson->videos()->create([
                    'uploaded_by' => $request->user()->id,
                    'title' => $data['video_title'],
                    'description' => $data['video_description'] ?? null,
                    'file_path' => $videoPath,
                    'mime_type' => $request->file('video')->getMimeType() ?: 'application/octet-stream',
                    'thumbnail_path' => $thumbnailPath,
                    'duration_seconds' => $data['video_duration_seconds'],
                    'sort_order' => (int) $lesson->videos()->max('sort_order') + 1,
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete(array_filter([$videoPath, $thumbnailPath]));
            throw $exception;
        }
    }
}
