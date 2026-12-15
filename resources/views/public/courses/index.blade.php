<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Temukan kursus pemrograman berdasarkan kategori dan level. Belajar coding dengan materi yang terarah di CodeAcademy Indonesia.">
    <title>Katalog Kursus — CodeAcademy Indonesia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-public-navigation />

    <main>
        <header class="home-hero py-5">
            <div class="container position-relative">
                <span class="section-eyebrow">Katalog belajar</span>
                <h1 class="display-4 fw-bold mt-3">Temukan kursus <span class="text-success">berikutnya.</span></h1>
                <p class="home-hero-copy mt-3 mb-0">Pilih topik dan level yang sesuai dengan langkah belajarmu.</p>
            </div>
        </header>

        <section class="container pb-5">
            <form method="GET" action="{{ route('courses.index') }}" class="card p-3 p-lg-4 mb-4" style="background:#101713">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4">
                        <label class="form-label" for="course-search">Cari kursus</label>
                        <div class="input-group">
                            <span class="input-group-text border-secondary bg-dark text-secondary"><i class="bi bi-search"></i></span>
                            <input id="course-search" name="search" value="{{ request('search') }}" class="form-control"
                                   placeholder="Contoh: HTML, Python, Laravel">
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label class="form-label" for="course-category">Kategori</label>
                        <select id="course-category" name="category" class="form-select">
                            <option value="">Semua kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label class="form-label" for="course-level">Level</label>
                        <select id="course-level" name="level" class="form-select">
                            <option value="">Semua level</option>
                            @foreach(['pemula' => 'Pemula', 'menengah' => 'Menengah', 'lanjut' => 'Lanjutan'] as $value => $label)
                                <option value="{{ $value }}" @selected(request('level') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label class="form-label" for="course-access">Akses</label>
                        <select id="course-access" name="access" class="form-select">
                            <option value="">Semua kursus</option>
                            <option value="free" @selected(request('access') === 'free')>Gratis</option>
                            <option value="premium" @selected(request('access') === 'premium')>Premium</option>
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-2 d-flex gap-2">
                        <button class="btn btn-success flex-grow-1" type="submit">Terapkan</button>
                        @if(request()->hasAny(['search', 'category', 'level', 'access']))
                            <a class="btn btn-outline-light" href="{{ route('courses.index') }}" aria-label="Hapus filter" title="Hapus filter"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </div>
            </form>

            @if($courses->isNotEmpty())
                <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                    <p class="text-secondary mb-0">Menampilkan {{ $courses->firstItem() }}–{{ $courses->lastItem() }} dari {{ $courses->total() }} kursus</p>
                </div>
                <div class="row g-4">
                    @foreach($courses as $course)
                        <div class="col-md-6 col-lg-4">
                            <article class="course-card d-flex flex-column p-4">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                    <span class="badge rounded-pill {{ $course->is_premium ? 'text-bg-warning' : 'text-bg-success' }}">{{ $course->is_premium ? 'Premium' : 'Gratis' }}</span>
                                    <span class="small text-secondary">{{ ucfirst($course->level) }}</span>
                                </div>
                                <p class="small text-success mb-2">{{ $course->category?->name ?? 'Pemrograman' }}</p>
                                <h2 class="h5 fw-bold">{{ $course->title }}</h2>
                                <p class="small text-secondary">{{ \Illuminate\Support\Str::limit($course->description, 135) }}</p>
                                <div class="d-flex flex-wrap gap-3 small text-secondary mb-4">
                                    <span><i class="bi bi-clock me-1"></i>{{ $course->duration_minutes }} menit</span>
                                    <span><i class="bi bi-people me-1"></i>{{ $course->enrollments_count }} siswa</span>
                                    <span><i class="bi bi-person me-1"></i>{{ $course->instructor?->name ?? 'Instruktur' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center gap-3 mt-auto pt-3 border-top border-secondary">
                                    <strong class="{{ $course->is_premium ? 'text-warning' : 'text-success' }}">
                                        {{ $course->is_premium ? 'Termasuk paket Premium' : 'Gratis' }}
                                    </strong>
                                    <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-success">Lihat detail <i class="bi bi-arrow-right ms-1"></i></a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">{{ $courses->links() }}</div>
            @else
                <div class="empty-state">
                    <i class="bi bi-search fs-1 text-success"></i>
                    <h2 class="h5 fw-bold mt-3">Kursus tidak ditemukan</h2>
                    <p class="text-secondary">Coba kata kunci atau filter lain untuk menemukan kursus.</p>
                    @if(request()->hasAny(['search', 'category', 'level', 'access']))
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-light">Hapus filter</a>
                    @endif
                </div>
            @endif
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
