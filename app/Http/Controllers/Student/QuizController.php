<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Services\CourseCompletionService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function __construct(private readonly CourseCompletionService $completionService) {}

    public function show(Request $request, Quiz $quiz): View|RedirectResponse
    {
        if ($redirect = $this->ensureStudentAccess($request, $quiz)) {
            return $redirect;
        }

        $attempts = $quiz->attempts()->where('user_id', $request->user()->id)->latest()->get();
        $questions = $this->questionsForStudent($quiz);

        return view('student.quiz.show', compact('quiz', 'attempts', 'questions'));
    }

    public function start(Request $request, Quiz $quiz): RedirectResponse
    {
        if ($redirect = $this->ensureStudentAccess($request, $quiz)) {
            return $redirect;
        }

        $attemptCount = $quiz->attempts()->where('user_id', $request->user()->id)->count();
        abort_if($attemptCount >= $quiz->attempt_limit, 429, 'Batas percobaan kuis telah tercapai.');

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $request->user()->id,
            'started_at' => now(),
        ]);

        return redirect()->route('student.quiz.attempt', [$quiz, $attempt]);
    }

    public function attempt(Request $request, Quiz $quiz, QuizAttempt $attempt): View|RedirectResponse
    {
        abort_unless($attempt->quiz_id === $quiz->id, 404);
        abort_unless($attempt->user_id === $request->user()->id, 403);
        abort_if($attempt->finished_at !== null, 409, 'Percobaan ini sudah selesai.');
        if ($redirect = $this->ensureStudentAccess($request, $quiz)) {
            return $redirect;
        }

        $questions = $this->questionsForStudent($quiz);

        $deadline = $quiz->duration_minutes
            ? $attempt->started_at->copy()->addMinutes($quiz->duration_minutes)
            : null;
        $remainingSeconds = $deadline
            ? max(0, $deadline->timestamp - now()->timestamp)
            : null;

        return view('student.quiz.attempt', compact('quiz', 'attempt', 'questions', 'remainingSeconds'));
    }

    public function submit(Request $request, Quiz $quiz, QuizAttempt $attempt): RedirectResponse
    {
        abort_unless($attempt->quiz_id === $quiz->id, 404);
        abort_unless($attempt->user_id === $request->user()->id, 403);
        abort_if($attempt->finished_at !== null, 409);
        if ($redirect = $this->ensureStudentAccess($request, $quiz)) {
            return $redirect;
        }

        $deadline = $quiz->duration_minutes
            ? $attempt->started_at->copy()->addMinutes($quiz->duration_minutes)
            : null;
        $answers = $deadline && now()->greaterThan($deadline)
            ? []
            : $request->input('answers', []);
        $questions = $quiz->questions()->with('options')->get();
        $totalPoints = (int) $questions->sum('points');
        $earnedPoints = 0;

        DB::transaction(function () use ($attempt, $questions, $answers, &$earnedPoints, $totalPoints, $quiz) {
            foreach ($questions as $question) {
                $isCorrect = false;
                $optionId = null;
                $answerText = null;

                if ($question->type === 'multiple_choice' || $question->type === 'boolean') {
                    $optionId = isset($answers[$question->id]) ? (int) $answers[$question->id] : null;
                    $option = $question->options()->find($optionId);
                    $isCorrect = (bool) ($option?->is_correct);
                } else {
                    $answerText = trim((string) ($answers[$question->id] ?? ''));
                    $correctAnswers = $question->options()
                        ->where('is_correct', true)
                        ->pluck('option_text')
                        ->map(fn ($value) => mb_strtolower(trim($value)));
                    $isCorrect = $correctAnswers->contains(mb_strtolower($answerText));
                }

                if ($isCorrect) {
                    $earnedPoints += (int) $question->points;
                }

                QuizAnswer::updateOrCreate(
                    ['quiz_attempt_id' => $attempt->id, 'question_id' => $question->id],
                    [
                        'question_option_id' => $optionId,
                        'answer_text' => $answerText,
                        'is_correct' => $isCorrect,
                    ],
                );
            }

            $score = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 2) : 0;
            $attempt->update([
                'finished_at' => now(),
                'score' => $score,
                'passed' => $score >= $quiz->passing_grade,
            ]);
        });

        $this->completionService->sync(
            $request->user(),
            Course::findOrFail($quiz->course_id),
        );

        return redirect()->route('student.quiz.result', [$quiz, $attempt])
            ->with('success', 'Jawaban berhasil dinilai.');
    }

    public function result(Request $request, Quiz $quiz, QuizAttempt $attempt): View|RedirectResponse
    {
        abort_unless($attempt->quiz_id === $quiz->id && $attempt->user_id === $request->user()->id, 403);
        if ($redirect = $this->ensureStudentAccess($request, $quiz)) {
            return $redirect;
        }

        $attempt->load(['answers.question.options']);
        $attemptCount = $quiz->attempts()->where('user_id', $request->user()->id)->count();
        $canRetry = $attemptCount < $quiz->attempt_limit;
        $timedOut = $quiz->duration_minutes
            && $attempt->finished_at
            && $attempt->finished_at->greaterThan($attempt->started_at->copy()->addMinutes($quiz->duration_minutes));

        return view('student.quiz.result', compact('quiz', 'attempt', 'canRetry', 'timedOut'));
    }

    private function ensureStudentAccess(Request $request, Quiz $quiz): ?RedirectResponse
    {
        abort_unless(
            $request->user()->enrollments()->where('course_id', $quiz->course_id)->exists(),
            403,
            'Daftar kursus terlebih dahulu.',
        );

        $course = $quiz->course;
        if ($course->is_premium && ! $request->user()->hasActivePremium()) {
            return redirect()
                ->route('student.premium.index')
                ->with('warning', 'Kuis ini memerlukan langganan Premium aktif.');
        }

        return null;
    }

    private function questionsForStudent(Quiz $quiz): Collection
    {
        $questions = $quiz->questions()->with('options')->get();
        if (! $quiz->shuffle_questions) {
            return $questions;
        }

        $questions = $questions->shuffle()->values();
        $questions->each(function ($question): void {
            $question->setRelation('options', $question->options->shuffle()->values());
        });

        return $questions;
    }
}
