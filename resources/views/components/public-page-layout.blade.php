@props(['title', 'description'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <meta property="og:title" content="{{ $title }} — CodeAcademy Indonesia">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="website">
    <title>{{ $title }} — CodeAcademy Indonesia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-public-navigation />

    <main>
        <header class="home-hero py-5">
            <div class="container">
                <p class="section-eyebrow mb-2">CodeAcademy Indonesia</p>
                <h1 class="display-5 fw-bold">{{ $title }}</h1>
                <p class="home-hero-copy mt-3 mb-0">{{ $description }}</p>
            </div>
        </header>
        <section class="container py-5">
            {{ $slot }}
        </section>
    </main>

    <footer class="home-footer py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <a class="fw-bold text-decoration-none text-light" href="{{ url('/') }}">
                <span class="brand-mark">&lt;/&gt;</span> CodeAcademy Indonesia
            </a>
            <nav aria-label="Informasi legal" class="d-flex flex-wrap gap-3">
                <a href="{{ route('pages.contact') }}">Kontak</a>
                <a href="{{ route('pages.privacy') }}">Kebijakan Privasi</a>
                <a href="{{ route('pages.terms') }}">Syarat &amp; Ketentuan</a>
            </nav>
            <small class="text-secondary">&copy; {{ date('Y') }} CodeAcademy Indonesia.</small>
        </div>
    </footer>
</body>
</html>
