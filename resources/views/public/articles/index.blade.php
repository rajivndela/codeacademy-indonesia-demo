<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Artikel, panduan, dan tips coding untuk membantu perjalanan belajar pemrogramanmu.">
    <title>Artikel & Tips Coding — CodeAcademy Indonesia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-public-navigation />

    <main>
        <header class="home-hero py-5">
            <div class="container position-relative">
                <span class="section-eyebrow">Catatan untuk perjalanan codingmu</span>
                <h1 class="display-4 fw-bold mt-3">Artikel & tips <span class="text-success">coding.</span></h1>
                <p class="home-hero-copy mt-3 mb-0">Panduan dan wawasan untuk membantumu belajar, berlatih, dan berkembang.</p>
            </div>
        </header>

        <section class="container pb-5">
            @if($articles->isNotEmpty())
                <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
                    <p class="text-secondary mb-0">{{ $articles->total() }} artikel tersedia</p>
                </div>
                <div class="row g-4">
                    @foreach($articles as $article)
                        <div class="col-md-6 col-lg-4">
                            <article class="feature-card d-flex flex-column p-4">
                                <span class="feature-icon"><i class="bi bi-journal-text"></i></span>
                                <p class="small text-secondary mt-4 mb-2">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $article->published_at?->format('d M Y') ?? 'Artikel' }}
                                </p>
                                <h2 class="h5 fw-bold">{{ $article->title }}</h2>
                                <p class="text-secondary flex-grow-1">{{ $article->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($article->content), 140) }}</p>
                                <div class="d-flex justify-content-between align-items-center gap-2 pt-3 border-top border-secondary">
                                    <small class="text-secondary">{{ $article->author?->name ?? 'Tim CodeAcademy' }}</small>
                                    <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-outline-success">Baca artikel <i class="bi bi-arrow-right ms-1"></i></a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">{{ $articles->links() }}</div>
            @else
                <div class="empty-state">
                    <i class="bi bi-journal-text fs-1 text-success"></i>
                    <h2 class="h5 fw-bold mt-3">Artikel sedang disiapkan</h2>
                    <p class="text-secondary mb-3">Belum ada artikel yang diterbitkan. Jelajahi kursus untuk mulai belajar.</p>
                    <a href="{{ route('courses.index') }}" class="btn btn-success">Lihat kursus</a>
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
