<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $article->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($article->content), 160) }}">
    <meta property="og:title" content="{{ $article->title }} — CodeAcademy Indonesia">
    <meta property="og:description" content="{{ $article->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($article->content), 160) }}">
    <meta property="og:type" content="article">
    <title>{{ $article->title }} — CodeAcademy Indonesia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-public-navigation />

    <main class="container py-5">
        <article class="mx-auto" style="max-width:780px">
            <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-light mb-4"><i class="bi bi-arrow-left me-1"></i>Semua artikel</a>
            <p class="section-eyebrow mb-2">Artikel CodeAcademy</p>
            <h1 class="display-5 fw-bold">{{ $article->title }}</h1>
            <div class="d-flex flex-wrap gap-3 text-secondary small mt-3 pb-4 border-bottom border-secondary">
                <span><i class="bi bi-person me-1"></i>{{ $article->author?->name ?? 'Tim CodeAcademy' }}</span>
                @if($article->published_at)
                    <time datetime="{{ $article->published_at->toDateString() }}"><i class="bi bi-calendar3 me-1"></i>{{ $article->published_at->format('d M Y') }}</time>
                @endif
            </div>
            @if($article->excerpt)
                <p class="lead text-secondary mt-4">{{ $article->excerpt }}</p>
            @endif
            <div class="article-content mt-4 lh-lg">{!! nl2br(e($article->content)) !!}</div>
            <div class="card mt-5" style="background:#101713">
                <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div><h2 class="h5 fw-bold mb-1">Siap mempraktikkan yang kamu pelajari?</h2><p class="text-secondary mb-0">Temukan kursus dan mulai belajar dengan terarah.</p></div>
                    <a class="btn btn-success flex-shrink-0" href="{{ route('courses.index') }}">Jelajahi kursus</a>
                </div>
            </div>
        </article>
    </main>

    <footer class="home-footer py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <a class="fw-bold text-decoration-none text-light" href="{{ url('/') }}"><span class="brand-mark">&lt;/&gt;</span> CodeAcademy Indonesia</a>
            <small class="text-secondary">&copy; {{ date('Y') }} CodeAcademy Indonesia.</small>
        </div>
    </footer>
</body>
</html>
