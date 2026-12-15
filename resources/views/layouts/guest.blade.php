<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CodeAcademy Indonesia') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="guest-body">
        <a href="{{ url('/') }}" class="auth-brand container">
            <span class="brand-mark">&lt;/&gt;</span>
            <span>CodeAcademy <span class="text-secondary">Indonesia</span></span>
        </a>
        <main class="auth-shell container">
            <section class="auth-aside">
                <span class="badge rounded-pill border border-success-subtle text-success px-3 py-2">BELAJAR • PRAKTIK • BERTUMBUH</span>
                <h1>Bangun masa depanmu lewat <span class="text-success">coding.</span></h1>
                <p>Temukan materi terarah, praktik langsung, dan progres belajar yang bisa kamu lanjutkan kapan saja.</p>
                <div class="auth-feature"><i class="bi bi-check-circle-fill"></i><span>Belajar sesuai ritme dan targetmu.</span></div>
                <div class="auth-feature"><i class="bi bi-check-circle-fill"></i><span>Latihan dan pantau progres dalam satu tempat.</span></div>
                <div class="auth-feature"><i class="bi bi-check-circle-fill"></i><span>Mulai dari materi yang sesuai levelmu.</span></div>
            </section>
            <section class="auth-panel">
                <div class="mb-4">
                    <h2 class="h3 fw-bold mb-1">Selamat datang</h2>
                    <p class="text-secondary mb-0">Masuk atau buat akun untuk melanjutkan perjalanan belajarmu.</p>
                </div>
                <x-auth-session-status class="mb-4" :status="session('status')" />
                {{ $slot }}
            </section>
        </main>
    </body>
</html>
