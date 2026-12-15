<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <p class="small text-success fw-semibold text-uppercase mb-1">{{ $quiz->type === 'exam' ? 'Ujian' : 'Kuis' }}</p>
                <h2 class="h4 mb-0 text-white">{{ $quiz->title }}</h2>
            </div>
            @if($remainingSeconds !== null)
                <div class="badge rounded-pill border border-warning-subtle text-warning fs-6 px-3 py-2"
                     id="quiz-countdown" data-remaining-seconds="{{ $remainingSeconds }}" role="timer" aria-live="polite">
                    <i class="bi bi-clock me-1"></i><span>Memuat waktu…</span>
                </div>
            @else
                <span class="badge rounded-pill border border-secondary text-secondary px-3 py-2">
                    <i class="bi bi-infinity me-1"></i>Tanpa batas waktu
                </span>
            @endif
        </div>
    </x-slot>

    <div class="container py-4">
        <form id="quiz-attempt-form" method="POST" action="{{ route('student.quiz.submit', [$quiz, $attempt]) }}">
            @csrf
            @foreach($questions as $index => $question)
                <section class="card text-white mb-3" style="background:#101713">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <h3 class="h6 fw-bold mb-0">{{ $index + 1 }}. {{ $question->question_text }}</h3>
                            <span class="badge rounded-pill border border-secondary text-secondary flex-shrink-0">{{ $question->points }} poin</span>
                        </div>
                        @if($question->type === 'short_answer')
                            <label class="form-label" for="answer-{{ $question->id }}">Jawabanmu</label>
                            <input id="answer-{{ $question->id }}" name="answers[{{ $question->id }}]"
                                   class="form-control" placeholder="Tulis jawaban di sini" required>
                        @else
                            @foreach($question->options as $option)
                                <label class="form-check d-flex align-items-center gap-2 border border-secondary rounded-3 p-3 mt-2"
                                       for="option{{ $option->id }}">
                                    <input class="form-check-input mt-0" type="radio" name="answers[{{ $question->id }}]"
                                           value="{{ $option->id }}" id="option{{ $option->id }}" required>
                                    <span class="text-light">{{ $option->option_text }}</span>
                                </label>
                            @endforeach
                        @endif
                    </div>
                </section>
            @endforeach

            @if($questions->isEmpty())
                <div class="empty-state mb-3">
                    <i class="bi bi-question-circle fs-2 text-success"></i>
                    <p class="text-secondary mt-2 mb-0">Belum ada soal dalam kuis ini.</p>
                </div>
            @else
                <button id="submit-quiz" class="btn btn-success btn-lg" type="submit">
                    Kirim jawaban <i class="bi bi-arrow-right ms-1"></i>
                </button>
            @endif
        </form>
    </div>

    @if($remainingSeconds !== null)
        <script>
            (() => {
                const timer = document.getElementById('quiz-countdown');
                const form = document.getElementById('quiz-attempt-form');
                const label = timer?.querySelector('span');
                if (!timer || !form || !label) return;

                let remaining = Number(timer.dataset.remainingSeconds);
                let submitting = false;
                const submitWhenExpired = () => {
                    if (submitting) return;
                    submitting = true;
                    label.textContent = 'Waktu habis · mengirim jawaban…';
                    form.noValidate = true;
                    form.requestSubmit();
                };
                const update = () => {
                    if (remaining <= 0) {
                        submitWhenExpired();
                        return;
                    }

                    const minutes = Math.floor(remaining / 60).toString().padStart(2, '0');
                    const seconds = (remaining % 60).toString().padStart(2, '0');
                    label.textContent = `${minutes}:${seconds}`;
                    timer.classList.toggle('border-danger-subtle', remaining <= 60);
                    timer.classList.toggle('text-danger', remaining <= 60);
                    remaining -= 1;
                };

                update();
                window.setInterval(update, 1000);
                form.addEventListener('submit', () => {
                    const button = document.getElementById('submit-quiz');
                    if (button) button.disabled = true;
                });
            })();
        </script>
    @endif
</x-app-layout>
