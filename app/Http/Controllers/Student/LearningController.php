<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonAttachment;
use App\Models\LessonProgress;
use App\Models\LessonVideo;
use App\Models\VideoWatchProgress;
use App\Services\CourseCompletionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LearningController extends Controller
{
    public function __construct(private readonly CourseCompletionService $completionService) {}

    public function show(Request $request, Course $course, Lesson $lesson): View|RedirectResponse
    {
        abort_unless($lesson->module->course_id === $course->id, 404);
        if ($course->is_premium && ! $request->user()->hasActivePremium()) {
            return redirect()
                ->route('student.premium.index')
                ->with('warning', 'Kursus ini memerlukan langganan Premium aktif untuk membuka materi.');
        }
        abort_unless(
            $request->user()->enrollments()->where('course_id', $course->id)->exists(),
            403,
            'Daftar kursus terlebih dahulu untuk membuka materi.',
        );

        $course->load(['modules.lessons']);
        $lesson->load([
            'videos' => fn ($query) => $query->orderBy('sort_order'),
            'exercises.submissions' => fn ($query) => $query
                ->where('user_id', $request->user()->id)
                ->latest(),
        ]);
        $lesson->load(['videos.watchProgress' => fn ($query) => $query->where('user_id', $request->user()->id)]);
        $progress = LessonProgress::where('user_id', $request->user()->id)
            ->whereIn('lesson_id', $course->modules->flatMap->lessons->pluck('id'))
            ->get()
            ->keyBy('lesson_id');

        return view('student.learning.lesson', [
            'course' => $course,
            'lesson' => $lesson,
            'progress' => $progress,
        ]);
    }

    public function complete(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless($lesson->module->course_id === $course->id, 404);
        abort_unless(
            $request->user()->enrollments()->where('course_id', $course->id)->exists()
                && ($course->is_premium === false || $request->user()->hasActivePremium()),
            $course->is_premium ? 402 : 403,
        );

        LessonProgress::updateOrCreate(
            ['user_id' => $request->user()->id, 'lesson_id' => $lesson->id],
            ['is_completed' => true, 'completed_at' => now()],
        );
        $this->completionService->sync($request->user(), $course);

        $courseLessons = $course->modules()
            ->with('lessons')
            ->get()
            ->flatMap->lessons
            ->values();
        $lessonIndex = $courseLessons->search(fn (Lesson $courseLesson) => $courseLesson->is($lesson));
        $nextLesson = $lessonIndex === false ? null : $courseLessons->get($lessonIndex + 1);

        if ($nextLesson) {
            return redirect()->route('student.learning.lesson', [$course, $nextLesson])
                ->with('success', 'Pelajaran selesai. Melanjutkan materi berikutnya.');
        }

        return back()->with('success', 'Pelajaran selesai. Semua materi pada modul ini telah ditandai.');
    }

    public function download(Request $request, Course $course, LessonAttachment $attachment): StreamedResponse
    {
        abort_unless($attachment->lesson->module->course_id === $course->id, 404);
        abort_unless(
            $request->user()->enrollments()->where('course_id', $course->id)->exists()
                && ($course->is_premium === false || $request->user()->hasActivePremium()),
            $course->is_premium ? 402 : 403,
        );

        abort_unless(Storage::disk('public')->exists($attachment->file_path), 404);

        return Storage::disk('public')->download(
            $attachment->file_path,
            $attachment->name,
        );
    }

    public function video(Request $request, Course $course, Lesson $lesson, LessonVideo $video): BinaryFileResponse
    {
        $this->ensureCourseAccess($request, $course, $lesson);
        abort_unless($video->lesson_id === $lesson->id, 404);
        abort_unless(Storage::disk('local')->exists($video->file_path), 404);

        return response()->file(Storage::disk('local')->path($video->file_path), [
            'Content-Type' => $video->mime_type,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function videoThumbnail(
        Request $request,
        Course $course,
        Lesson $lesson,
        LessonVideo $video,
    ): BinaryFileResponse {
        $this->ensureCourseAccess($request, $course, $lesson);
        abort_unless($video->lesson_id === $lesson->id, 404);
        abort_unless($video->thumbnail_path && Storage::disk('local')->exists($video->thumbnail_path), 404);

        return response()->file(Storage::disk('local')->path($video->thumbnail_path), [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function saveVideoProgress(
        Request $request,
        Course $course,
        Lesson $lesson,
        LessonVideo $video,
    ): JsonResponse {
        $this->ensureCourseAccess($request, $course, $lesson);
        abort_unless($video->lesson_id === $lesson->id, 404);

        $data = $request->validate([
            'position_seconds' => ['required', 'integer', 'min:0'],
        ]);

        abort_if(
            $video->duration_seconds > 0 && $data['position_seconds'] > $video->duration_seconds,
            422,
            'Posisi tontonan melebihi durasi video.',
        );

        $watchProgress = VideoWatchProgress::firstOrCreate(
            ['lesson_video_id' => $video->id, 'user_id' => $request->user()->id],
            ['position_seconds' => 0],
        );
        $position = max($watchProgress->position_seconds, $data['position_seconds']);
        $completed = $video->duration_seconds > 0
            && $position >= max(0, $video->duration_seconds - 10);

        $watchProgress->update([
            'position_seconds' => $position,
            'completed_at' => $completed ? ($watchProgress->completed_at ?? now()) : $watchProgress->completed_at,
        ]);

        return response()->json([
            'position_seconds' => $watchProgress->position_seconds,
            'completed' => $watchProgress->completed_at !== null,
        ]);
    }

    private function ensureCourseAccess(Request $request, Course $course, Lesson $lesson): void
    {
        abort_unless($lesson->module->course_id === $course->id, 404);
        abort_unless(
            $request->user()->enrollments()->where('course_id', $course->id)->exists()
                && (! $course->is_premium || $request->user()->hasActivePremium()),
            $course->is_premium ? 402 : 403,
        );
    }
}
