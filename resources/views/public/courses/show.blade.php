<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($course->description), 160) }}">
    <meta property="og:title" content="{{ $course->title }} — CodeAcademy Indonesia">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($course->description), 160) }}">
    <meta property="og:type" content="website">
    <title>{{ $course->title }} — CodeAcademy Indonesia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-public-navigation />

    <main>
        <header class="home-hero py-5">
            <div class="container position-relative">
                <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-light mb-4"><i class="bi bi-arrow-left me-1"></i>Kembali ke katalog</a>
                <div class="row g-4 align-items-end">
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge rounded-pill border border-success-subtle text-success">{{ $course->category?->name ?? 'Pemrograman' }}</span>
                            <span class="badge rounded-pill {{ $course->is_premium ? 'text-bg-warning' : 'text-bg-success' }}">{{ $course->is_premium ? 'Premium' : 'Gratis' }}</span>
                            <span class="badge rounded-pill border border-secondary text-secondary">{{ ucfirst($course->level) }}</span>
                        </div>
                        <h1 class="display-4 fw-bold">{{ $course->title }}</h1>
                        <p class="home-hero-copy mt-3 mb-0">{{ $course->description }}</p>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-flex flex-wrap gap-4 text-secondary">
                            <span><i class="bi bi-clock text-success me-1"></i>{{ $course->duration_minutes }} menit</span>
                            <span><i class="bi bi-people text-success me-1"></i>{{ $course->enrollments_count }} siswa</span>
                            <span><i class="bi bi-star-fill text-warning me-1"></i>{{ number_format($course->reviews_avg_rating ?? 0, 1) }} ({{ $course->reviews->count() }} ulasan)</span>
                        </div>
                        <p class="small text-secondary mt-2 mb-0"><i class="bi bi-person text-success me-1"></i>Instruktur: {{ $course->instructor?->name ?? 'Tim CodeAcademy' }}</p>
                    </div>
                </div>
            </div>
        </header>

        <section class="container pb-5">
            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <section class="card text-white" style="background:#101713">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-end gap-3 mb-3">
                                <div>
                                    <p class="section-eyebrow mb-1">Rencana belajar</p>
                                    <h2 class="h4 fw-bold mb-0">Kurikulum kursus</h2>
                                </div>
                                <span class="small text-secondary">{{ $courseLessons->count() }} pelajaran</span>
                            </div>

                            @if($isEnrolled && $courseLessons->isNotEmpty())
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between small mb-2">
                                        <span class="text-secondary">Progres belajar</span>
                                        <span class="text-success fw-semibold">{{ $completedLessonCount }}/{{ $courseLessons->count() }} selesai · {{ $progressPercentage }}%</span>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Progres kursus"
                                         aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width:{{ $progressPercentage }}%"></div>
                                    </div>
                                </div>
                            @endif

                            @forelse($course->modules as $module)
                                <section class="border-top border-secondary py-3">
                                    <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                        <div>
                                            <h3 class="h6 fw-bold mb-1">{{ $module->title }}</h3>
                                            @if($module->description)<p class="small text-secondary mb-0">{{ $module->description }}</p>@endif
                                        </div>
                                        <span class="badge rounded-pill border border-secondary text-secondary">{{ $module->lessons->count() }} pelajaran</span>
                                    </div>
                                    @forelse($module->lessons as $lesson)
                                        @php($lessonComplete = $completedLessonIds->has($lesson->id))
                                        <div class="d-flex justify-content-between align-items-center gap-3 py-2">
                                            <span class="{{ $lessonComplete ? 'text-success' : 'text-light' }}">
                                                <i class="bi {{ $lessonComplete ? 'bi-check-circle-fill' : 'bi-play-circle' }} me-2"></i>{{ $lesson->title }}
                                            </span>
                                            <span class="small text-secondary text-nowrap">{{ $lesson->duration_minutes }} mnt</span>
                                        </div>
                                    @empty
                                        <p class="small text-secondary mb-0">Pelajaran dalam modul ini sedang disiapkan.</p>
                                    @endforelse
                                </section>
                            @empty
                                <div class="empty-state mt-3">
                                    <i class="bi bi-journal-code fs-2 text-success"></i>
                                    <p class="text-secondary mt-2 mb-0">Kurikulum kursus sedang disusun.</p>
                                </div>
                            @endforelse

                            @if($isEnrolled && $canAccessCourse && $course->quizzes->isNotEmpty())
                                <section class="border-top border-secondary pt-4 mt-2">
                                    <h3 class="h6 fw-bold mb-3">Kuis dan ujian</h3>
                                    <div class="d-grid gap-2">
                                        @foreach($course->quizzes as $quiz)
                                            <a href="{{ route('student.quiz.show', $quiz) }}" class="btn btn-outline-light d-flex justify-content-between align-items-center text-start">
                                                <span><i class="bi bi-patch-question text-success me-2"></i>{{ $quiz->title }}</span>
                                                <span class="small text-secondary">{{ $quiz->type === 'exam' ? 'Ujian' : 'Kuis' }} <i class="bi bi-arrow-right ms-1"></i></span>
                                            </a>
                                        @endforeach
                                    </div>
                                </section>
                            @endif
                        </div>
                    </section>

                    @if($isEnrolled)
                        <section class="card text-white mt-4" style="background:#101713">
                            <div class="card-body p-4">
                                <p class="section-eyebrow mb-1">Bagikan pengalaman</p>
                                <h2 class="h5 fw-bold">{{ $studentReview ? 'Perbarui ulasanmu' : 'Beri ulasan kursus' }}</h2>
                                <form method="POST" action="{{ route('student.courses.reviews.store', $course) }}" class="mt-3">
                                    @csrf
                                    <label class="form-label" for="review-rating">Penilaian</label>
                                    <select id="review-rating" name="rating" class="form-select mb-3" required>
                                        @foreach([5 => '5 — Sangat baik', 4 => '4 — Baik', 3 => '3 — Cukup', 2 => '2 — Kurang', 1 => '1 — Buruk'] as $rating => $label)
                                            <option value="{{ $rating }}" @selected(old('rating', $studentReview?->rating ?? 5) == $rating)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <label class="form-label" for="review-comment">Ulasan <span class="text-secondary fw-normal">(opsional)</span></label>
                                    <textarea id="review-comment" name="comment" class="form-control mb-3" rows="4" maxlength="2000"
                                              placeholder="Apa yang paling membantu dari kursus ini?">{{ old('comment', $studentReview?->comment ?? '') }}</textarea>
                                    <button class="btn btn-success" type="submit"><i class="bi bi-star me-1"></i>{{ $studentReview ? 'Simpan perubahan' : 'Kirim ulasan' }}</button>
                                </form>
                            </div>
                        </section>
                    @endif

                    <section class="mt-4">
                        <div class="d-flex justify-content-between align-items-end mb-3">
                            <div><p class="section-eyebrow mb-1">Pengalaman siswa</p><h2 class="h5 fw-bold mb-0">Ulasan kursus</h2></div>
                            <span class="small text-secondary">{{ $course->reviews->count() }} ulasan</span>
                        </div>
                        @forelse($course->reviews->sortByDesc('created_at') as $review)
                            <article class="card text-white mb-2" style="background:#101713">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <div><strong>{{ $review->user?->name ?? 'Siswa' }}</strong><small class="d-block text-secondary">{{ $review->created_at->format('d M Y') }}</small></div>
                                        <span class="text-warning text-nowrap" aria-label="Nilai {{ $review->rating }} dari 5">
                                            @for($star = 1; $star <= 5; $star++)<i class="bi {{ $star <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
                                        </span>
                                    </div>
                                    @if($review->comment)<p class="text-secondary mt-3 mb-0">{{ $review->comment }}</p>@endif
                                </div>
                            </article>
                        @empty
                            <div class="empty-state"><p class="text-secondary mb-0">Belum ada ulasan. Jadilah siswa pertama yang berbagi pengalaman.</p></div>
                        @endforelse
                    </section>
                </div>

                <aside class="col-lg-4">
                    <div class="card text-white course-enrollment-card">
                        <div class="card-body p-4">
                            <p class="section-eyebrow mb-2">Mulai perjalananmu</p>
                            <h2 class="h3 fw-bold {{ $course->is_premium ? 'text-warning' : 'text-success' }}">
                                {{ $course->is_premium ? 'Kursus Premium' : 'Gratis' }}
                            </h2>
                            @if($course->is_premium)
                                <p class="small text-secondary">Akses termasuk dalam paket langganan Premium bulanan atau tahunan.</p>
                            @endif
                            <ul class="list-unstyled text-secondary small my-4">
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>{{ $courseLessons->count() }} pelajaran terstruktur</li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Progres belajar tersimpan</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Kuis dan latihan sesuai kursus</li>
                            </ul>

                            @if($isEnrolled && ! $canAccessCourse)
                                <div class="alert alert-warning small">Langganan premium aktif diperlukan untuk membuka materi ini.</div>
                                <a href="{{ route('student.premium.index') }}" class="btn btn-warning w-100">Lihat paket premium</a>
                            @elseif($isEnrolled && $nextLesson)
                                <a href="{{ route('student.learning.lesson', [$course, $nextLesson]) }}" class="btn btn-success w-100">
                                    {{ $completedLessonCount ? 'Lanjutkan belajar' : 'Mulai belajar' }} <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @elseif($isEnrolled && $certificateReady)
                                <div class="alert alert-success small"><i class="bi bi-patch-check me-1"></i>Persyaratan sertifikat sudah terpenuhi.</div>
                                <form method="POST" action="{{ route('student.certificates.generate', $course) }}">
                                    @csrf
                                    <button class="btn btn-success w-100" type="submit">Terbitkan sertifikat</button>
                                </form>
                            @elseif($isEnrolled && $pendingExams->isNotEmpty())
                                <div class="alert alert-info small">Semua pelajaran selesai. Lulus ujian wajib untuk memenuhi syarat sertifikat.</div>
                                <a href="{{ route('student.quiz.show', $pendingExams->first()) }}" class="btn btn-success w-100">
                                    Lanjutkan ujian <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @elseif($isEnrolled)
                                <button class="btn btn-secondary w-100" type="button" disabled>Materi kursus sedang disiapkan</button>
                            @elseif($isStudent && ! $canAccessCourse)
                                <p class="small text-secondary">Kursus ini memerlukan langganan premium aktif.</p>
                                <a href="{{ route('student.premium.index') }}" class="btn btn-warning w-100">Lihat paket premium</a>
                            @elseif($isStudent)
                                <form method="POST" action="{{ route('student.courses.enroll', $course) }}">
                                    @csrf
                                    <button class="btn btn-success w-100" type="submit">Daftar kursus gratis</button>
                                </form>
                            @elseif(auth()->check())
                                <p class="small text-secondary">Masuk sebagai siswa untuk mendaftar dan mengikuti kursus ini.</p>
                                <a href="{{ url('/dashboard') }}" class="btn btn-outline-light w-100">Buka dashboard</a>
                            @else
                                <a href="{{ route('register') }}" class="btn btn-success w-100">
                                    {{ $course->is_premium ? 'Daftar untuk akses Premium' : 'Daftar untuk mulai belajar' }}
                                </a>
                                <p class="text-center small text-secondary mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
                            @endif
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </main>

    <footer class="home-footer py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <a class="fw-bold text-decoration-none text-light" href="{{ url('/') }}"><span class="brand-mark">&lt;/&gt;</span> CodeAcademy Indonesia</a>
            <small class="text-secondary">&copy; {{ date('Y') }} CodeAcademy Indonesia.</small>
        </div>
    </footer>
</body>
</html>
