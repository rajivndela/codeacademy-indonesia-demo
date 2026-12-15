<!DOCTYPE html>
<html lang="id" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $settings['seo_description'] ?? 'Belajar pemrograman interaktif dari nol hingga mahir bersama CodeAcademy Indonesia.' }}">
    <meta property="og:title" content="CodeAcademy Indonesia — Belajar Coding dengan Terarah">
    <meta property="og:description" content="{{ $settings['seo_description'] ?? 'Belajar pemrograman melalui materi terstruktur, latihan, dan progres belajar.' }}">
    <meta property="og:type" content="website">
    <title>CodeAcademy Indonesia — Belajar Coding dengan Terarah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-public-navigation />

    <main>
        <section class="home-hero">
            <div class="container position-relative">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7" data-aos="fade-up">
                        <span class="badge rounded-pill border border-success-subtle text-success px-3 py-2 mb-4">
                            <i class="bi bi-stars me-1"></i> Platform belajar coding interaktif
                        </span>
                        <h1>Belajar coding.<br><span class="text-success">Bangun masa depan.</span></h1>
                        <p class="home-hero-copy mt-4 mb-4">
                            Mulai dari dasar, praktik langsung, dan pantau perkembanganmu lewat materi yang tersusun dalam satu perjalanan belajar.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-success btn-lg px-4">Lanjutkan belajar <i class="bi bi-arrow-right ms-1"></i></a>
                            @else
                                <a href="{{ route('register') }}" class="btn btn-success btn-lg px-4">Mulai belajar gratis <i class="bi bi-arrow-right ms-1"></i></a>
                            @endauth
                            <a href="{{ route('courses.index') }}" class="btn btn-outline-light btn-lg px-4">Jelajahi kursus</a>
                        </div>
                        <div class="d-flex flex-wrap gap-4 mt-4 text-secondary small">
                            <span><i class="bi bi-check-circle text-success me-1"></i> Materi terstruktur</span>
                            <span><i class="bi bi-check-circle text-success me-1"></i> Latihan praktis</span>
                            <span><i class="bi bi-check-circle text-success me-1"></i> Progres tersimpan</span>
                        </div>
                    </div>
                    <div class="col-lg-5" data-aos="fade-left">
                        <div class="terminal-card">
                            <div class="terminal-bar">
                                <span class="terminal-dot bg-danger"></span>
                                <span class="terminal-dot bg-warning"></span>
                                <span class="terminal-dot bg-success"></span>
                                <span class="ms-auto small text-secondary font-monospace">perjalanan.js</span>
                            </div>
                            <div class="terminal-code">
                                <span class="text-secondary">// langkah kecil, hasil nyata</span><br>
                                <span class="text-success">const</span> tujuan = <span class="text-warning">"developer"</span>;<br><br>
                                <span class="text-success">for</span> (<span class="text-warning">const</span> hari <span class="text-success">of</span> perjalanan) {<br>
                                &nbsp;&nbsp;belajar();<br>
                                &nbsp;&nbsp;praktik();<br>
                                &nbsp;&nbsp;berkembang();<br>
                                }<br><br>
                                <span class="text-success">console</span>.log(<span class="text-warning">"Kamu pasti bisa."</span>);
                                <span class="terminal-cursor" aria-hidden="true">_</span>
                            </div>
                            <div class="px-4 pb-4 d-flex flex-wrap gap-2">
                                <span class="badge rounded-pill border border-secondary text-secondary">Materi</span>
                                <span class="badge rounded-pill border border-secondary text-secondary">Praktik</span>
                                <span class="badge rounded-pill border border-secondary text-secondary">Progres</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container pb-5">
            <div class="row g-3">
                <div class="col-6 col-lg-4">
                    <div class="home-stat h-100" data-aos="fade-up"><strong>{{ number_format($publishedCourseCount) }}</strong><span class="text-secondary">Kursus tersedia</span></div>
                </div>
                <div class="col-6 col-lg-4">
                    <div class="home-stat h-100" data-aos="fade-up" data-aos-delay="80"><strong>{{ number_format($categories->count()) }}</strong><span class="text-secondary">Kategori belajar</span></div>
                </div>
                <div class="col-lg-4">
                    <div class="home-stat h-100" data-aos="fade-up" data-aos-delay="160"><strong><i class="bi bi-code-slash"></i></strong><span class="text-secondary">Belajar, praktik, dan pantau progres</span></div>
                </div>
            </div>
        </section>

        <section id="tentang" class="home-section">
            <div class="container">
                <div class="row align-items-end g-3 mb-4" data-aos="fade-up">
                    <div class="col">
                        <span class="section-eyebrow">Cara belajar yang jelas</span>
                        <h2 class="section-heading mt-2 mb-0">Semua yang kamu butuhkan untuk terus maju.</h2>
                    </div>
                </div>
                <div class="row g-3">
                    @foreach([
                        ['bi-journal-code', 'Materi terstruktur', 'Ikuti pelajaran yang disusun per kursus dan modul agar langkah belajarmu lebih mudah diikuti.'],
                        ['bi-terminal', 'Praktik langsung', 'Gunakan editor untuk mencoba ide, menulis kode, dan melihat hasilnya dalam alur belajar.'],
                        ['bi-graph-up-arrow', 'Progres yang terlihat', 'Tandai pelajaran selesai, kerjakan kuis dan tugas, lalu pantau pencapaian belajarmu.'],
                    ] as [$icon, $title, $description])
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <article class="feature-card p-4">
                                <span class="feature-icon"><i class="bi {{ $icon }}"></i></span>
                                <h3 class="h5 fw-bold mt-4">{{ $title }}</h3>
                                <p class="text-secondary mb-0">{{ $description }}</p>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="kursus" class="home-section">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-aos="fade-up">
                    <div>
                        <span class="section-eyebrow">Mulai dari sini</span>
                        <h2 class="section-heading mt-2 mb-0">Kursus pilihan</h2>
                    </div>
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-light">Lihat semua kursus <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
                @if($featuredCourses->isNotEmpty())
                    <div class="row g-4">
                        @foreach($featuredCourses as $course)
                            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <article class="course-card d-flex flex-column p-4">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                        <span class="badge rounded-pill {{ $course->is_premium ? 'text-bg-warning' : 'text-bg-success' }}">{{ $course->is_premium ? 'Premium' : 'Gratis' }}</span>
                                        <span class="small text-secondary">{{ ucfirst($course->level) }}</span>
                                    </div>
                                    <p class="small text-success mb-2">{{ $course->category?->name ?? 'Pemrograman' }}</p>
                                    <h3 class="h5 fw-bold">{{ $course->title }}</h3>
                                    <p class="text-secondary small flex-grow-1">{{ \Illuminate\Support\Str::limit($course->description, 115) }}</p>
                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top border-secondary">
                                        <span class="small text-secondary"><i class="bi bi-clock me-1"></i>{{ $course->duration_minutes }} menit</span>
                                        <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-success">Lihat kursus</a>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-journal-code fs-1 text-success"></i>
                        <h3 class="h5 fw-bold mt-3">Kursus sedang disiapkan</h3>
                        <p class="text-secondary mb-0">Kembali lagi nanti untuk melihat kursus yang sudah tersedia.</p>
                    </div>
                @endif
            </div>
        </section>

        <section id="kategori" class="home-section">
            <div class="container">
                <div class="mb-4" data-aos="fade-up">
                    <span class="section-eyebrow">Temukan minatmu</span>
                    <h2 class="section-heading mt-2 mb-0">Jelajahi kategori belajar</h2>
                </div>
                @if($categories->isNotEmpty())
                    <div class="row g-3">
                        @foreach($categories as $category)
                            <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 70 }}">
                                <a href="{{ route('courses.index', ['category' => $category->id]) }}" class="feature-card d-flex h-100 align-items-center gap-3 p-3 text-decoration-none">
                                    <span class="feature-icon flex-shrink-0"><i class="bi bi-code-square"></i></span>
                                    <span class="min-w-0">
                                        <strong class="d-block text-light">{{ $category->name }}</strong>
                                        <small class="text-secondary">{{ $category->courses_count }} kursus</small>
                                    </span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-collection fs-1 text-success"></i>
                        <p class="text-secondary mt-3 mb-0">Kategori belajar akan muncul di sini setelah tersedia.</p>
                    </div>
                @endif
            </div>
        </section>

        <section id="harga" class="home-section">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <span class="section-eyebrow">Pilih sesuai kebutuhan</span>
                    <h2 class="section-heading mt-2">Paket belajar</h2>
                    <p class="text-secondary mb-0">Lihat pilihan paket yang tersedia. Pembayaran hanya aktif setelah metode resmi dikonfigurasi.</p>
                </div>
                @if($plans->isNotEmpty())
                    <div class="row g-4 justify-content-center">
                        @foreach($plans as $plan)
                            @php
                                $isFreePlan = $plan->price <= 0;
                                $planUrl = auth()->check()
                                    ? (auth()->user()->hasRole('siswa') ? route('student.premium.index') : url('/dashboard'))
                                    : route('register');
                            @endphp
                            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <article class="plan-card {{ !$isFreePlan ? 'plan-card-featured' : '' }} d-flex flex-column p-4">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <h3 class="h5 fw-bold mb-1">{{ $plan->name }}</h3>
                                            <p class="text-secondary small">{{ $plan->description ?: 'Pilihan belajar CodeAcademy Indonesia.' }}</p>
                                        </div>
                                        @if(!$isFreePlan)
                                            <span class="badge rounded-pill border border-success-subtle text-success">Premium</span>
                                        @endif
                                    </div>
                                    <p class="display-6 fw-bold text-success my-3">
                                        {{ $isFreePlan ? 'Gratis' : 'Rp'.number_format($plan->price, 0, ',', '.') }}
                                        @if(!$isFreePlan)<span class="fs-6 text-secondary fw-normal">/ {{ $plan->billing_cycle === 'yearly' ? 'tahun' : 'bulan' }}</span>@endif
                                    </p>
                                    <p class="text-secondary small flex-grow-1">{{ $isFreePlan ? 'Mulai belajar tanpa biaya.' : $plan->duration_days.' hari akses' }}</p>
                                    <a href="{{ $planUrl }}" class="btn {{ $isFreePlan ? 'btn-outline-light' : 'btn-success' }} w-100">
                                        {{ auth()->check() ? 'Lihat paket' : 'Buat akun untuk mulai' }}
                                    </a>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-box-seam fs-1 text-success"></i>
                        <p class="text-secondary mt-3 mb-0">Informasi paket akan ditampilkan setelah tersedia.</p>
                    </div>
                @endif
            </div>
        </section>

        <section id="faq" class="home-section">
            <div class="container" style="max-width:900px">
                <div class="text-center mb-4" data-aos="fade-up">
                    <span class="section-eyebrow">Punya pertanyaan?</span>
                    <h2 class="section-heading mt-2">Pertanyaan umum</h2>
                </div>
                <div class="accordion" id="faqCodeAcademy">
                    @foreach([
                        ['Apakah tersedia kursus gratis?', 'Kursus dengan label gratis dapat diikuti setelah kamu mendaftar dan masuk sebagai siswa.'],
                        ['Bagaimana cara mendapat sertifikat?', 'Selesaikan semua pelajaran dan penuhi persyaratan kursus sebelum mengajukan sertifikat.'],
                        ['Apakah progres belajar tersimpan?', 'Pelajaran yang kamu tandai selesai tercatat pada akun agar progres dapat dilanjutkan kembali.'],
                        ['Bisakah menjalankan PHP dan Python?', 'Editor mendukung PHP dan Python. Eksekusi kode membutuhkan Docker runner terisolasi yang telah aktif di server.'],
                        ['Bagaimana cara berlangganan paket premium?', 'Paket ditampilkan sebagai informasi. Pembayaran baru dapat diproses setelah penyedia pembayaran resmi dikonfigurasi.'],
                    ] as $index => $faq)
                        <div class="accordion-item border-secondary mb-2" style="background:#101713" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                            <h3 class="accordion-header">
                                <button class="accordion-button faq-accordion-button {{ $index ? 'collapsed' : '' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq{{ $index }}"
                                        aria-expanded="{{ $index ? 'false' : 'true' }}" aria-controls="faq{{ $index }}">
                                    {{ $faq[0] }}
                                </button>
                            </h3>
                            <div id="faq{{ $index }}" class="accordion-collapse collapse {{ $index ? '' : 'show' }}"
                                 data-bs-parent="#faqCodeAcademy">
                                <div class="accordion-body text-secondary">{{ $faq[1] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="home-section">
            <div class="container text-center" data-aos="zoom-in">
                <span class="section-eyebrow">Langkah pertamamu dimulai sekarang</span>
                <h2 class="section-heading mt-2">Belajar sedikit demi sedikit. Terus berkembang.</h2>
                <p class="text-secondary mt-3">Pilih kursus yang sesuai, praktikkan, lalu lanjutkan progresmu.</p>
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-success btn-lg mt-2">Buka dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-success btn-lg mt-2">Buat akun gratis</a>
                @endauth
            </div>
        </section>
    </main>

    <footer class="home-footer py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <a class="fw-bold text-decoration-none text-light" href="{{ route('home') }}"><span class="brand-mark">&lt;/&gt;</span> CodeAcademy Indonesia</a>
            <nav aria-label="Informasi legal" class="d-flex flex-wrap gap-3">
                <a href="{{ route('pages.contact') }}">Kontak</a>
                <a href="{{ route('pages.privacy') }}">Kebijakan Privasi</a>
                <a href="{{ route('pages.terms') }}">Syarat &amp; Ketentuan</a>
            </nav>
            <small class="text-secondary">&copy; {{ date('Y') }} CodeAcademy Indonesia. Belajar dan bertumbuh bersama.</small>
        </div>
    </footer>
</body>
</html>
