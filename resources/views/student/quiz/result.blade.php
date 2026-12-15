<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="small text-success fw-semibold text-uppercase mb-1">{{ $quiz->type === 'exam' ? 'Hasil ujian' : 'Hasil kuis' }}</p>
            <h2 class="h4 mb-0 text-white">{{ $quiz->title }}</h2>
        </div>
    </x-slot>

    <div class="container py-4">
        <section class="card text-white mb-4" style="background:#101713">
            <div class="card-body text-center py-5">
                @if($timedOut)
                    <div class="badge rounded-pill border border-warning-subtle text-warning mb-3"><i class="bi bi-clock-history me-1"></i>Waktu pengerjaan habis</div>
                @endif
                <p class="section-eyebrow mb-2">Nilai akhirmu</p>
                <h1 class="display-2 fw-bold {{ $attempt->passed ? 'text-success' : 'text-danger' }}">{{ $attempt->score }}%</h1>
                <span class="badge rounded-pill {{ $attempt->passed ? 'text-bg-success' : 'text-bg-danger' }} px-3 py-2">
                    {{ $attempt->passed ? 'LULUS' : 'BELUM LULUS' }}
                </span>
                <p class="text-secondary mt-3 mb-0">Nilai minimum untuk lulus: {{ $quiz->passing_grade }}%</p>
                <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                    @if($canRetry)
                        <form method="POST" action="{{ route('student.quiz.start', $quiz) }}">
                            @csrf
                            <button class="btn btn-success" type="submit"><i class="bi bi-arrow-repeat me-1"></i>Coba lagi</button>
                        </form>
                    @endif
                    <a href="{{ route('courses.show', $quiz->course) }}" class="btn btn-outline-light">Kembali ke kursus</a>
                </div>
            </div>
        </section>

        <div class="d-flex justify-content-between align-items-end gap-3 mb-3">
            <div>
                <p class="section-eyebrow mb-1">Tinjau jawaban</p>
                <h3 class="h5 fw-bold mb-0">Pembahasan</h3>
            </div>
            <span class="small text-secondary">{{ $attempt->answers->count() }} soal</span>
        </div>
        @foreach($attempt->answers as $answer)
            <section class="card text-white mb-3" style="background:#101713">
                <div class="card-body p-4">
                    <h4 class="h6 fw-bold">{{ $answer->question->question_text }}</h4>
                    <p class="mb-2 {{ $answer->is_correct ? 'text-success' : 'text-danger' }}">
                        <i class="bi {{ $answer->is_correct ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }} me-1"></i>
                        Jawabanmu: {{ $answer->option?->option_text ?? $answer->answer_text ?? 'Tidak dijawab' }}
                    </p>
                    @if(!$answer->is_correct)
                        @php($correctOption = $answer->question->options->firstWhere('is_correct', true))
                        @if($correctOption)<p class="small text-secondary mb-2">Jawaban benar: {{ $correctOption->option_text }}</p>@endif
                    @endif
                    @if($answer->question->explanation)
                        <p class="small text-secondary mb-0"><strong>Pembahasan:</strong> {{ $answer->question->explanation }}</p>
                    @endif
                </div>
            </section>
        @endforeach
    </div>
</x-app-layout>
