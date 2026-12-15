<nav class="navbar navbar-expand-lg navbar-dark home-navbar" aria-label="Navigasi utama">
    <div class="container py-2">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            <span class="brand-mark">&lt;/&gt;</span> CodeAcademy <span class="text-secondary">Indonesia</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav"
                aria-controls="publicNav" aria-expanded="true" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse show" id="publicNav">
            <ul class="navbar-nav mx-auto my-3 my-lg-0 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link text-light {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                       href="{{ route('courses.index') }}">Kursus</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light {{ request()->routeIs('articles.*') ? 'active' : '' }}"
                       href="{{ route('articles.index') }}">Artikel</a>
                </li>
                <li class="nav-item"><a class="nav-link text-light {{ request()->routeIs('pages.categories') ? 'active' : '' }}" href="{{ route('pages.categories') }}">Kategori</a></li>
                <li class="nav-item"><a class="nav-link text-light {{ request()->routeIs('pages.pricing') ? 'active' : '' }}" href="{{ route('pages.pricing') }}">Harga</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('pages.about', 'pages.contact', 'pages.faq', 'pages.privacy', 'pages.terms') ? 'active' : '' }}"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Informasi</a>
                    <ul class="dropdown-menu">
                       <li><a class="dropdown-item" href="{{ route('pages.about') }}">Tentang Kami</a></li>
                       <li><a class="dropdown-item" href="{{ route('pages.faq') }}">FAQ</a></li>
                       <li><a class="dropdown-item" href="{{ route('pages.contact') }}">Kontak</a></li>
                       <li><a class="dropdown-item" href="{{ route('pages.privacy') }}">Kebijakan Privasi</a></li>
                       <li><a class="dropdown-item" href="{{ route('pages.terms') }}">Syarat &amp; Ketentuan</a></li>
                    </ul>
                </li>
            </ul>
            <div class="d-flex flex-column flex-sm-row gap-2">
                @auth
                    <a class="btn btn-success px-4" href="{{ url('/dashboard') }}">Buka dashboard <i class="bi bi-arrow-up-right ms-1"></i></a>
                @else
                    <a class="btn btn-outline-light px-4" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-success px-4" href="{{ route('register') }}">Buat akun</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
