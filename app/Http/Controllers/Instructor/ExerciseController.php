<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Exercise;
use App\Models\ExerciseSubmission;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExerciseController extends Controller
{
    public function index(Course $course, Lesson $lesson): View
    {
        $this->authorizeLesson($course, $lesson);

        return view('instructor.exercises.index', [
            'course' => $course,
            'lesson' => $lesson,
            'exercises' => $lesson->exercises()->withCount('submissions')->get(),
            'editing' => request()->integer('edit')
                ? $lesson->exercises()->findOrFail(request()->integer('edit'))
                : null,
            'routePrefix' => $this->routePrefix(request()),
        ]);
    }

    public function store(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorizeLesson($course, $lesson);
        $lesson->exercises()->create($this->validated($request) + [
            'created_by' => $request->user()->id,
            'sort_order' => (int) $lesson->exercises()->max('sort_order') + 1,
        ]);

        return back()->with('success', 'Latihan berhasil dibuat.');
    }

    public function update(Request $request, Course $course, Lesson $lesson, Exercise $exercise): RedirectResponse
    {
        $this->authorizeExercise($course, $lesson, $exercise);

        if ($exercise->submissions()->exists()) {
            return back()->with('error', 'Latihan tidak dapat diubah setelah siswa mengirim jawaban.');
        }

        $exercise->update($this->validated($request));

        return back()->with('success', 'Latihan berhasil diperbarui.');
    }

    public function destroy(Course $course, Lesson $lesson, Exercise $exercise): RedirectResponse
    {
        $this->authorizeExercise($course, $lesson, $exercise);
        $exercise->delete();

        return back()->with('success', 'Latihan berhasil dihapus.');
    }

    public function submissions(Course $course, Lesson $lesson, Exercise $exercise): View
    {
        $this->authorizeExercise($course, $lesson, $exercise);

        return view('instructor.exercises.submissions', [
            'course' => $course,
            'lesson' => $lesson,
            'exercise' => $exercise,
            'submissions' => $exercise->submissions()->with('user')->latest()->paginate(20),
            'routePrefix' => $this->routePrefix(request()),
        ]);
    }

    public function grade(
        Request $request,
        Course $course,
        Lesson $lesson,
        Exercise $exercise,
        ExerciseSubmission $submission,
    ): RedirectResponse {
        $this->authorizeExercise($course, $lesson, $exercise);
        abort_unless($submission->exercise_id === $exercise->id, 404);

        $data = $request->validate([
            'status' => ['required', 'in:accepted,needs_revision'],
            'score' => ['nullable', 'integer', 'between:0,100'],
            'feedback' => ['nullable', 'string', 'max:3000'],
        ]);

        $submission->update($data + ['reviewed_at' => now()]);

        return back()->with('success', 'Penilaian latihan berhasil disimpan.');
    }

    /**
     * @return array{title: string, description: string, instructions: string, difficulty: string, language: string, starter_code: string, hint: ?string, solution: ?string}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:3000'],
            'instructions' => ['required', 'string', 'max:5000'],
            'difficulty' => ['required', 'in:beginner,intermediate,advanced'],
            'language' => ['required', 'in:html,css,javascript,php,python,typescript,sql,dart,bash'],
            'starter_code' => ['required', 'string', 'max:20000'],
            'hint' => ['nullable', 'string', 'max:2000'],
            'solution' => ['nullable', 'string', 'max:20000'],
        ]);
    }

    private function authorizeLesson(Course $course, Lesson $lesson): void
    {
        abort_unless(
            request()->user()->hasRole('administrator')
                || $course->instructor_id === request()->user()->id,
            403,
        );
        abort_unless($lesson->module->course_id === $course->id, 404);
    }

    private function authorizeExercise(Course $course, Lesson $lesson, Exercise $exercise): void
    {
        $this->authorizeLesson($course, $lesson);
        abort_unless($exercise->lesson_id === $lesson->id, 404);
    }

    private function routePrefix(Request $request): string
    {
        return $request->user()->hasRole('administrator') ? 'admin' : 'instructor';
    }
}
