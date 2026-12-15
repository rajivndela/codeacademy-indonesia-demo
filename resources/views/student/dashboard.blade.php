<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <p class="small text-success fw-semibold text-uppercase mb-1">Ruang belajarmu</p>
                <h2 class="h4 mb-0 text-white">Selamat datang, {{ Auth::user()->name }}</h2>
            </div>
            <a href="{{ route('courses.index') }}" class="btn btn-success"><i class="bi bi-compass me-1"></i>Jelajahi kursus</a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="row g-3">
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100 text-white" style="background:#101713">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="feature-icon"><i class="bi bi-journal-check"></i></span>
                        <div><small class="text-secondary">Kursus diikuti</small><h3 class="h3 text-success mb-0">{{ $totalEnrollments }}</h3></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100 text-white" style="background:#101713">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="feature-icon"><i class="bi bi-hourglass-split"></i></span>
                        <div><small class="text-secondary">Sedang dipelajari</small><h3 class="h3 text-success mb-0">{{ $unfinishedEnrollments }}</h3></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100 text-white" style="background:#101713">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="feature-icon"><i class="bi bi-patch-check"></i></span>
                        <div><small class="text-secondary">Sertifikat</small><h3 class="h3 text-success mb-0">{{ $totalCertificates }}</h3></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('student.editor') }}" class="card h-100 text-decoration-none text-white" style="background:#101713">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="feature-icon"><i class="bi bi-code-slash"></i></span>
                        <div><small class="text-secondary">Butuh latihan?</small><span class="d-block fw-bold">Buka code editor <i class="bi bi-arrow-up-right"></i></span></div>
                    </div>
                </a>
            </div>
        </div>

        <section class="mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <div>
                    <p class="section-eyebrow mb-1">Lanjutkan progres</p>
                    <h3 class="h4 fw-bold mb-0">Kursus saya</h3>
                </div>
                <a href="{{ route('student.certificates.index') }}" class="btn btn-outline-light btn-sm">Sertifikat saya</a>
            </div>

            @if($enrollments->isNotEmpty())
                <div class="row g-3">
                    @foreach($enrollments as $enrollment)
                        @php
                            $course = $enrollment->course;
                            $courseLessons = $course->modules->flatMap->lessons;
                            $completedCount = $courseLessons->filter(fn ($lesson) => $completedLessonIds->has($lesson->id))->count();
                            $progressPercentage = $courseLessons->isNotEmpty() ? (int) round($completedCount / $courseLessons->count() * 100) : 0;
                            $nextLesson = $courseLessons->first(fn ($lesson) => ! $completedLessonIds->has($lesson->id));
                        @endphp
                        <div class="col-md-6 col-xl-4">
                            <article class="card h-100 text-white" style="background:#101713">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <span class="badge rounded-pill border border-success-subtle text-success">{{ $course->category?->name ?? 'Kursus' }}</span>
                                        <span class="small text-secondary">{{ $progressPercentage }}%</span>
                                    </div>
                                    <h4 class="h5 fw-bold mt-3">{{ $course->title }}</h4>
                                    <div class="progress my-2" role="progressbar" aria-label="Progres {{ $course->title }}"
                                         aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width:{{ $progressPercentage }}%"></div>
                                    </div>
                                    <p class="small text-secondary">{{ $completedCount }} dari {{ $courseLessons->count() }} pelajaran selesai</p>
                                    <div class="mt-auto">
                                        @if($course->is_premium && ! $hasPremiumAccess)
                                            <p class="small text-warning"><i class="bi bi-lock me-1"></i>Akses kursus ini memerlukan langganan Premium aktif.</p>
                                            <a class="btn btn-outline-warning w-100" href="{{ route('student.premium.index') }}">
                                                Lihat paket Premium <i class="bi bi-arrow-right ms-1"></i>
                                            </a>
                                        @elseif($nextLesson)
                                            <a class="btn btn-success w-100" href="{{ route('student.learning.lesson', [$course, $nextLesson]) }}">
                                                Lanjutkan belajar <i class="bi bi-arrow-right ms-1"></i>
                                            </a>
                                        @elseif($courseLessons->isNotEmpty())
                                            <a class="btn btn-outline-success w-100" href="{{ route('courses.show', $course) }}">Lihat kursus selesai</a>
                                        @else
                                            <a class="btn btn-outline-light w-100" href="{{ route('courses.show', $course) }}">Lihat kursus</a>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-journal-bookmark fs-1 text-success"></i>
                    <h4 class="h5 fw-bold mt-3">Mulai perjalanan belajarmu</h4>
                    <p class="text-secondary">Pilih kursus pertama dan pelajari materi sesuai ritmemu.</p>
                    <a href="{{ route('courses.index') }}" class="btn btn-success">Jelajahi katalog</a>
                </div>
            @endif
        </section>

        @if($recommendations->isNotEmpty())
            <section class="mt-5">
                <div class="d-flex justify-content-between align-items-end gap-2 mb-3">
                    <div>
                        <p class="section-eyebrow mb-1">Pilihan berikutnya</p>
                        <h3 class="h4 fw-bold mb-0">Kursus untuk dijelajahi</h3>
                    </div>
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-light btn-sm">Lihat katalog</a>
                </div>
                <div class="row g-3">
                    @foreach($recommendations as $course)
                        <div class="col-md-6 col-xl-3">
                            <article class="card h-100 text-white" style="background:#101713">
                                <div class="card-body d-flex flex-column">
                                    <span class="small text-success">{{ $course->category?->name ?? 'Pemrograman' }}</span>
                                    <h4 class="h6 fw-bold mt-2">{{ $course->title }}</h4>
                                    <p class="small text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($course->description, 90) }}</p>
                                    <a class="btn btn-sm btn-outline-success" href="{{ route('courses.show', $course) }}">Lihat detail</a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
