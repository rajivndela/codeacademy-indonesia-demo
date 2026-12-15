<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class QuizController extends Controller
{
    public function index(Course $course): View
    {
        $this->authorizeCourse(request(), $course);

        return view('instructor.quizzes.index', [
            'course' => $course,
            'quizzes' => $course->quizzes()
                ->with(['questions.options'])
                ->withCount(['questions', 'attempts'])
                ->latest()
                ->get(),
            'routePrefix' => request()->user()->hasRole('administrator')
                ? 'admin.quizzes'
                : 'instructor.quizzes',
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeCourse($request, $course);
        $data = $request->validate([
            'title' => ['required','string','max:150'],
            'description' => ['nullable','string','max:1000'],
            'type' => ['required','in:quiz,exam'],
            'duration_minutes' => ['nullable','integer','min:1','max:1440'],
            'passing_grade' => ['required','integer','min:1','max:100'],
            'attempt_limit' => ['required','integer','min:1','max:100'],
            'shuffle_questions' => ['nullable','boolean'],
        ]);
        $data['course_id'] = $course->id;
        $data['shuffle_questions'] = $request->boolean('shuffle_questions');
        Quiz::create($data);
        return back()->with('success', 'Kuis berhasil dibuat.');
    }

    public function update(Request $request, Course $course, Quiz $quiz): RedirectResponse
    {
        $this->ensureOwnedQuiz($request, $course, $quiz);
        if ($quiz->attempts()->exists()) {
            return back()->with('error', 'Pengaturan kuis tidak dapat diubah setelah ada siswa yang mulai mengerjakan.');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'in:quiz,exam'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'passing_grade' => ['required', 'integer', 'min:1', 'max:100'],
            'attempt_limit' => ['required', 'integer', 'min:1', 'max:100'],
            'shuffle_questions' => ['nullable', 'boolean'],
        ]);
        $data['shuffle_questions'] = $request->boolean('shuffle_questions');
        $quiz->update($data);

        return back()->with('success', 'Pengaturan kuis berhasil diperbarui.');
    }

    public function destroy(Request $request, Course $course, Quiz $quiz): RedirectResponse
    {
        $this->ensureOwnedQuiz($request, $course, $quiz);
        if ($quiz->attempts()->exists()) {
            return back()->with('error', 'Kuis tidak dapat dihapus karena sudah memiliki riwayat percobaan siswa.');
        }

        $quiz->delete();

        return back()->with('success', 'Kuis berhasil dihapus.');
    }

    public function addQuestion(Request $request, Course $course, Quiz $quiz): RedirectResponse
    {
        $this->ensureOwnedQuiz($request, $course, $quiz);
        if ($quiz->attempts()->exists()) {
            return back()->with('error', 'Soal tidak dapat ditambah setelah ada siswa yang mulai mengerjakan kuis.');
        }

        $data = $this->validateQuestion($request);

        DB::transaction(function () use ($quiz, $data) {
            $question = $quiz->questions()->create([
                'question_text' => $data['question_text'],
                'type' => $data['type'],
                'points' => $data['points'],
                'explanation' => $data['explanation'] ?? null,
            ]);
            $this->saveQuestionOptions($question, $data);
        });

        return back()->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function updateQuestion(Request $request, Course $course, Quiz $quiz, Question $question): RedirectResponse
    {
        $this->ensureOwnedQuiz($request, $course, $quiz);
        abort_unless($question->quiz_id === $quiz->id, 404);
        if ($quiz->attempts()->exists()) {
            return back()->with('error', 'Soal tidak dapat diubah setelah ada siswa yang mulai mengerjakan kuis.');
        }

        $data = $this->validateQuestion($request);
        DB::transaction(function () use ($question, $data) {
            $question->update([
                'question_text' => $data['question_text'],
                'type' => $data['type'],
                'points' => $data['points'],
                'explanation' => $data['explanation'] ?? null,
            ]);
            $question->options()->delete();
            $this->saveQuestionOptions($question, $data);
        });

        return back()->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroyQuestion(Request $request, Course $course, Quiz $quiz, Question $question): RedirectResponse
    {
        $this->ensureOwnedQuiz($request, $course, $quiz);
        abort_unless($question->quiz_id === $quiz->id, 404);
        if ($quiz->attempts()->exists()) {
            return back()->with('error', 'Soal tidak dapat dihapus karena kuis sudah memiliki riwayat percobaan.');
        }

        $question->delete();

        return back()->with('success', 'Pertanyaan berhasil dihapus.');
    }

    private function ensureOwnedQuiz(Request $request, Course $course, Quiz $quiz): void
    {
        $this->authorizeCourse($request, $course);
        abort_unless($quiz->course_id === $course->id, 404);
    }

    private function authorizeCourse(Request $request, Course $course): void
    {
        abort_unless(
            $request->user()->hasRole('administrator')
                || $course->instructor_id === $request->user()->id,
            403,
        );
    }

    private function validateQuestion(Request $request): array
    {
        $rules = [
            'question_text' => ['required', 'string', 'max:3000'],
            'type' => ['required', 'in:multiple_choice,boolean,short_answer'],
            'points' => ['required', 'integer', 'min:1', 'max:100'],
            'explanation' => ['nullable', 'string', 'max:3000'],
        ];

        if ($request->input('type') === 'short_answer') {
            $rules['correct_answer'] = ['required', 'string', 'max:500'];
        } else {
            $rules['options'] = ['required', 'array', 'min:2', 'max:10'];
            $rules['options.*.text'] = ['required', 'string', 'max:500'];
            $rules['correct_option'] = ['required', 'integer', Rule::in(array_keys($request->input('options', [])))];
        }

        return $request->validate($rules);
    }

    private function saveQuestionOptions(Question $question, array $data): void
    {
        if ($data['type'] === 'short_answer') {
            $question->options()->create([
                'option_text' => $data['correct_answer'],
                'is_correct' => true,
            ]);

            return;
        }

        foreach ($data['options'] as $index => $option) {
            $question->options()->create([
                'option_text' => $option['text'],
                'is_correct' => (int) $index === (int) $data['correct_option'],
            ]);
        }
    }
}
