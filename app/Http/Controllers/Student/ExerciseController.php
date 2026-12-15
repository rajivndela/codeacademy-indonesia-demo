<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Exercise;
use App\Models\ExerciseSubmission;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function submit(Request $request, Course $course, Lesson $lesson, Exercise $exercise): RedirectResponse
    {
        $this->ensureAccess($request, $course, $lesson, $exercise);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:20000'],
        ]);

        ExerciseSubmission::create([
            'exercise_id' => $exercise->id,
            'user_id' => $request->user()->id,
            'code' => $data['code'],
            'status' => 'submitted',
        ]);

        return back()->with('success', 'Jawaban latihan berhasil dikirim dan menunggu pemeriksaan instruktur.');
    }

    public function run(Request $request, Course $course, Lesson $lesson, Exercise $exercise): \Illuminate\Http\JsonResponse
    {
        $this->ensureAccess($request, $course, $lesson, $exercise);

        abort_unless(in_array($exercise->language, ['php', 'python'], true), 422, 'Bahasa ini dijalankan langsung di pratinjau browser.');

        $request->merge(['language' => $exercise->language]);
        return app(CodeEditorController::class)->run($request);
    }

    private function ensureAccess(Request $request, Course $course, Lesson $lesson, Exercise $exercise): void
    {
        abort_unless($lesson->module->course_id === $course->id && $exercise->lesson_id === $lesson->id, 404);
        abort_unless(
            $request->user()->enrollments()->where('course_id', $course->id)->exists()
                && (! $course->is_premium || $request->user()->hasActivePremium()),
            $course->is_premium ? 402 : 403,
        );
    }
}
