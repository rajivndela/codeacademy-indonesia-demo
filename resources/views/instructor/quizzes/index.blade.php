<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="small text-success fw-semibold text-uppercase mb-1">Kelola penilaian</p>
            <h2 class="h4 mb-0 text-white">Kuis dan ujian · {{ $course->title }}</h2>
        </div>
    </x-slot>

    <div class="container py-4">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <section class="card text-white" style="background:#101713">
                    <div class="card-body p-4">
                        <p class="section-eyebrow mb-1">Buat penilaian</p>
                        <h3 class="h5 fw-bold">Tambah kuis atau ujian</h3>
                        <form method="POST" action="{{ route($routePrefix.'.store', $course) }}" class="mt-3">
                            @csrf
                            <label class="form-label" for="quiz-title">Judul</label>
                            <input id="quiz-title" name="title" class="form-control mb-3" value="{{ old('title') }}" required>

                            <label class="form-label" for="quiz-description">Deskripsi</label>
                            <textarea id="quiz-description" name="description" class="form-control mb-3" rows="3">{{ old('description') }}</textarea>

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="form-label" for="quiz-type">Jenis</label>
                                    <select id="quiz-type" name="type" class="form-select">
                                        <option value="quiz" @selected(old('type') === 'quiz')>Kuis</option>
                                        <option value="exam" @selected(old('type') === 'exam')>Ujian</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="quiz-duration">Durasi (menit)</label>
                                    <input id="quiz-duration" type="number" name="duration_minutes" class="form-control" min="1" max="1440" value="{{ old('duration_minutes') }}" placeholder="Kosongkan jika tanpa batas">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="quiz-passing">Nilai kelulusan (%)</label>
                                    <input id="quiz-passing" type="number" name="passing_grade" class="form-control" min="1" max="100" value="{{ old('passing_grade', 70) }}" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="quiz-attempts">Batas percobaan</label>
                                    <input id="quiz-attempts" type="number" name="attempt_limit" class="form-control" min="1" max="100" value="{{ old('attempt_limit', 3) }}" required>
                                </div>
                            </div>
                            <label class="form-check d-flex align-items-center gap-2 mt-3">
                                <input type="checkbox" name="shuffle_questions" value="1" class="form-check-input mt-0" @checked(old('shuffle_questions'))>
                                <span class="small">Acak urutan soal dan pilihan</span>
                            </label>
                            <button class="btn btn-success mt-3" type="submit"><i class="bi bi-plus-lg me-1"></i>Buat kuis</button>
                        </form>
                    </div>
                </section>
            </div>

            <div class="col-lg-7">
                <div class="d-flex justify-content-between align-items-end gap-3 mb-3">
                    <div><p class="section-eyebrow mb-1">Materi penilaian</p><h3 class="h5 fw-bold mb-0">Kuis kursus ini</h3></div>
                    <span class="small text-secondary">{{ $quizzes->count() }} kuis</span>
                </div>

                @forelse($quizzes as $quiz)
                    <article class="card text-white mb-3" style="background:#101713">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                                <div>
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        <span class="badge rounded-pill {{ $quiz->type === 'exam' ? 'text-bg-warning' : 'text-bg-success' }}">{{ $quiz->type === 'exam' ? 'Ujian' : 'Kuis' }}</span>
                                        <span class="badge rounded-pill border border-secondary text-secondary">{{ $quiz->questions_count }} soal</span>
                                        <span class="badge rounded-pill border border-secondary text-secondary">{{ $quiz->attempts_count }} percobaan</span>
                                    </div>
                                    <h4 class="h5 fw-bold mb-1">{{ $quiz->title }}</h4>
                                    @if($quiz->description)<p class="small text-secondary mb-0">{{ $quiz->description }}</p>@endif
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <button class="btn btn-sm btn-outline-light" type="button" data-bs-toggle="collapse" data-bs-target="#quiz-settings-{{ $quiz->id }}" aria-expanded="false">
                                        <i class="bi bi-gear me-1"></i>Pengaturan
                                    </button>
                                    <form method="POST" action="{{ route($routePrefix.'.destroy', [$course, $quiz]) }}"
                                          onsubmit="return confirm('Hapus kuis ini? Riwayat yang sudah dikerjakan tidak dapat dihapus.')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" @disabled($quiz->attempts_count > 0) title="{{ $quiz->attempts_count ? 'Kuis memiliki riwayat percobaan' : 'Hapus kuis' }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="collapse mt-3" id="quiz-settings-{{ $quiz->id }}">
                                <form method="POST" action="{{ route($routePrefix.'.update', [$course, $quiz]) }}" class="border border-secondary rounded-3 p-3">
                                    @csrf @method('PUT')
                                    @if($quiz->attempts_count)
                                        <p class="small text-warning mb-3"><i class="bi bi-lock me-1"></i>Pengaturan dikunci karena siswa sudah mulai mengerjakan.</p>
                                    @endif
                                    <div class="row g-2">
                                        <div class="col-md-8"><label class="form-label small" for="title-{{ $quiz->id }}">Judul</label><input id="title-{{ $quiz->id }}" name="title" class="form-control" value="{{ $quiz->title }}" required @disabled($quiz->attempts_count > 0)></div>
                                        <div class="col-md-4"><label class="form-label small" for="type-{{ $quiz->id }}">Jenis</label><select id="type-{{ $quiz->id }}" name="type" class="form-select" @disabled($quiz->attempts_count > 0)><option value="quiz" @selected($quiz->type === 'quiz')>Kuis</option><option value="exam" @selected($quiz->type === 'exam')>Ujian</option></select></div>
                                        <div class="col-12"><label class="form-label small" for="description-{{ $quiz->id }}">Deskripsi</label><textarea id="description-{{ $quiz->id }}" name="description" class="form-control" rows="2" @disabled($quiz->attempts_count > 0)>{{ $quiz->description }}</textarea></div>
                                        <div class="col-sm-4"><label class="form-label small" for="duration-{{ $quiz->id }}">Durasi (menit)</label><input id="duration-{{ $quiz->id }}" type="number" name="duration_minutes" class="form-control" min="1" max="1440" value="{{ $quiz->duration_minutes }}" @disabled($quiz->attempts_count > 0)></div>
                                        <div class="col-sm-4"><label class="form-label small" for="passing-{{ $quiz->id }}">Nilai lulus (%)</label><input id="passing-{{ $quiz->id }}" type="number" name="passing_grade" class="form-control" min="1" max="100" value="{{ $quiz->passing_grade }}" required @disabled($quiz->attempts_count > 0)></div>
                                        <div class="col-sm-4"><label class="form-label small" for="limit-{{ $quiz->id }}">Batas percobaan</label><input id="limit-{{ $quiz->id }}" type="number" name="attempt_limit" class="form-control" min="1" max="100" value="{{ $quiz->attempt_limit }}" required @disabled($quiz->attempts_count > 0)></div>
                                        <div class="col-12"><label class="form-check d-flex align-items-center gap-2"><input type="checkbox" name="shuffle_questions" value="1" class="form-check-input mt-0" @checked($quiz->shuffle_questions) @disabled($quiz->attempts_count > 0)><span class="small">Acak soal dan pilihan jawaban</span></label></div>
                                    </div>
                                    @if(!$quiz->attempts_count)<button class="btn btn-sm btn-success mt-3" type="submit">Simpan pengaturan</button>@endif
                                </form>
                            </div>

                            <div class="border-top border-secondary mt-4 pt-3">
                                <h5 class="h6 fw-bold mb-3">Daftar soal</h5>
                                @forelse($quiz->questions as $question)
                                    <details class="border border-secondary rounded-3 p-3 mb-2">
                                        <summary class="d-flex justify-content-between align-items-center gap-2">
                                            <span>{{ $question->question_text }}</span>
                                            <span class="badge rounded-pill border border-secondary text-secondary">{{ $question->points }} poin</span>
                                        </summary>
                                        <div class="mt-3">
                                            @if($quiz->attempts_count)
                                                <p class="small text-warning mb-2">Soal dikunci karena kuis sudah memiliki riwayat percobaan.</p>
                                                <ul class="small text-secondary mb-0">@foreach($question->options as $option)<li>{{ $option->option_text }} @if($option->is_correct)<span class="text-success">(jawaban benar)</span>@endif</li>@endforeach</ul>
                                            @else
                                                <form method="POST" action="{{ route($routePrefix.'.questions.update', [$course, $quiz, $question]) }}"
                                                      x-data="{ questionType: @js($question->type) }">
                                                    @csrf @method('PUT')
                                                    <label class="form-label small" for="question-{{ $question->id }}">Pertanyaan</label>
                                                    <textarea id="question-{{ $question->id }}" name="question_text" class="form-control mb-2" rows="2" required>{{ $question->question_text }}</textarea>
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-sm-8">
                                                            <label class="form-label small" for="question-type-{{ $question->id }}">Jenis jawaban</label>
                                                            <select id="question-type-{{ $question->id }}" name="type" class="form-select" x-model="questionType">
                                                                <option value="multiple_choice">Pilihan ganda</option>
                                                                <option value="boolean">Benar atau salah</option>
                                                                <option value="short_answer">Isian singkat</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-sm-4"><label class="form-label small" for="question-points-{{ $question->id }}">Poin</label><input id="question-points-{{ $question->id }}" type="number" name="points" class="form-control" min="1" max="100" value="{{ $question->points }}" required></div>
                                                    </div>
                                                    <div x-show="questionType === 'short_answer'">
                                                        <label class="form-label small" for="correct-answer-{{ $question->id }}">Jawaban benar</label>
                                                        <input id="correct-answer-{{ $question->id }}" name="correct_answer" class="form-control mb-2"
                                                               value="{{ $question->options->firstWhere('is_correct', true)?->option_text }}"
                                                               x-bind:required="questionType === 'short_answer'" x-bind:disabled="questionType !== 'short_answer'">
                                                    </div>
                                                    <div x-show="questionType !== 'short_answer'">
                                                        <p class="small text-secondary mb-2">Pilih opsi yang benar:</p>
                                                        @foreach($question->options as $index => $option)
                                                            <label class="input-group mb-2">
                                                                <span class="input-group-text">
                                                                    <input type="radio" name="correct_option" value="{{ $index }}" @checked($option->is_correct)
                                                                           x-bind:disabled="questionType === 'short_answer'">
                                                                </span>
                                                                <input name="options[{{ $index }}][text]" class="form-control" value="{{ $option->option_text }}"
                                                                       x-bind:required="questionType !== 'short_answer'" x-bind:disabled="questionType === 'short_answer'">
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                    <label class="form-label small" for="explanation-{{ $question->id }}">Pembahasan</label>
                                                    <textarea id="explanation-{{ $question->id }}" name="explanation" class="form-control mb-2" rows="2">{{ $question->explanation }}</textarea>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <button class="btn btn-sm btn-success" type="submit">Simpan soal</button>
                                                        <button class="btn btn-sm btn-outline-danger" type="submit" form="delete-question-{{ $question->id }}">Hapus soal</button>
                                                    </div>
                                                </form>
                                                <form id="delete-question-{{ $question->id }}" method="POST" action="{{ route($routePrefix.'.questions.destroy', [$course, $quiz, $question]) }}" onsubmit="return confirm('Hapus pertanyaan ini?')">
                                                    @csrf @method('DELETE')
                                                </form>
                                            @endif
                                        </div>
                                    </details>
                                @empty
                                    <p class="small text-secondary">Belum ada soal. Tambahkan soal di bawah.</p>
                                @endforelse
                            </div>

                            @if(!$quiz->attempts_count)
                                <div class="border-top border-secondary mt-4 pt-3">
                                    <h5 class="h6 fw-bold">Tambah soal</h5>
                                    <form method="POST" action="{{ route($routePrefix.'.questions.store', [$course, $quiz]) }}"
                                          x-data="{ questionType: 'multiple_choice' }">
                                        @csrf
                                        <textarea name="question_text" class="form-control mb-2" rows="2" placeholder="Tulis pertanyaan" required></textarea>
                                        <div class="row g-2 mb-2">
                                            <div class="col-sm-8">
                                                <label class="form-label small" for="new-question-type-{{ $quiz->id }}">Jenis jawaban</label>
                                                <select id="new-question-type-{{ $quiz->id }}" name="type" class="form-select" x-model="questionType">
                                                    <option value="multiple_choice">Pilihan ganda</option>
                                                    <option value="boolean">Benar atau salah</option>
                                                    <option value="short_answer">Isian singkat</option>
                                                </select>
                                            </div>
                                            <div class="col-sm-4"><label class="form-label small">Poin</label><input type="number" name="points" class="form-control" min="1" max="100" value="1" required></div>
                                        </div>
                                        <div x-show="questionType === 'short_answer'">
                                            <label class="form-label small" for="new-answer-{{ $quiz->id }}">Jawaban benar</label>
                                            <input id="new-answer-{{ $quiz->id }}" name="correct_answer" class="form-control mb-2" placeholder="Masukkan jawaban benar"
                                                   x-bind:required="questionType === 'short_answer'" x-bind:disabled="questionType !== 'short_answer'">
                                        </div>
                                        <div x-show="questionType !== 'short_answer'">
                                            <p class="small text-secondary mb-2">Pilih opsi yang benar:</p>
                                            @for($i = 0; $i < 4; $i++)
                                                <label class="input-group mb-2">
                                                    <span class="input-group-text"><input type="radio" name="correct_option" value="{{ $i }}" @checked($i === 0) x-bind:disabled="questionType === 'short_answer'"></span>
                                                    <input name="options[{{ $i }}][text]" class="form-control" placeholder="Opsi {{ $i + 1 }}"
                                                           x-bind:required="questionType !== 'short_answer' && {{ $i < 2 ? 'true' : 'false' }}"
                                                           x-bind:disabled="questionType === 'short_answer'">
                                                </label>
                                            @endfor
                                        </div>
                                        <label class="form-label small" for="new-explanation-{{ $quiz->id }}">Pembahasan (opsional)</label>
                                        <textarea id="new-explanation-{{ $quiz->id }}" name="explanation" class="form-control mb-3" rows="2"></textarea>
                                        <button class="btn btn-outline-success btn-sm" type="submit"><i class="bi bi-plus-lg me-1"></i>Tambah soal</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-patch-question fs-1 text-success"></i>
                        <h3 class="h5 fw-bold mt-3">Belum ada kuis</h3>
                        <p class="text-secondary mb-0">Buat kuis atau ujian untuk mengukur pemahaman siswa.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
