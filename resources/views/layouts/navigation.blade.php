@php
    $user = auth()->user();
    $dashboardRoute = match ($user->role?->name) {
        'administrator' => 'admin.dashboard',
        'instruktur' => 'instructor.dashboard',
        default => 'student.dashboard',
    };
@endphp

<nav class="navbar navbar-expand-lg navbar-dark app-navbar" aria-label="Navigasi utama">
    <div class="container-fluid px-3 px-xl-4">
        <a class="navbar-brand fw-bold me-lg-3" href="{{ route($dashboardRoute) }}">
            <span class="brand-mark">&lt;/&gt;</span>
            <span class="ms-2">CodeAcademy</span>
        </a>
        <div class="navbar-collapse" id="appNavigation">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}"
                       @if(request()->routeIs($dashboardRoute)) aria-current="page" @endif
                       href="{{ route($dashboardRoute) }}">Dashboard</a>
                </li>

                @if($user->hasRole('administrator'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}" href="{{ route('admin.courses.index') }}">Kursus</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Pengguna</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}" href="{{ route('admin.transactions.index') }}">Transaksi</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.categories.*', 'admin.plans.*', 'admin.articles.*', 'admin.certificates.*', 'admin.reports.*', 'admin.audit.*', 'admin.notifications.*', 'admin.settings.*') ? 'active' : '' }}"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Kelola</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}">Kategori</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.plans.index') }}">Paket premium</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.projects.index') }}">Proyek akhir</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.articles.index') }}">Artikel</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.certificates.index') }}">Sertifikat</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.reports.index') }}">Laporan</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.audit.index') }}">Audit log</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.notifications.index') }}">Notifikasi</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.settings.index') }}">Pengaturan</a></li>
                        </ul>
                    </li>
                @elseif($user->hasRole('instruktur'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('instructor.courses.*') ? 'active' : '' }}" href="{{ route('instructor.courses.index') }}">Kursus saya</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('instructor.lessons.*', 'instructor.modules.*', 'instructor.quizzes.*', 'instructor.assignments.*', 'instructor.students.*') ? 'active' : '' }}"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Pengajaran</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('instructor.courses.index') }}">Materi & modul</a></li>
                            @if($user->instructedCourses()->exists())
                                @php($firstCourse = $user->instructedCourses()->orderBy('title')->first())
                                <li><a class="dropdown-item" href="{{ route('instructor.quizzes.index', $firstCourse) }}">Kuis kursus</a></li>
                                <li><a class="dropdown-item" href="{{ route('instructor.assignments.index', $firstCourse) }}">Tugas kursus</a></li>
                                <li><a class="dropdown-item" href="{{ route('instructor.students.index', $firstCourse) }}">Progres siswa</a></li>
                            @endif
                        </ul>
                    </li>
                @elseif($user->hasRole('siswa'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('student.editor') ? 'active' : '' }}" href="{{ route('student.editor') }}">Code editor</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('student.premium.*', 'student.notifications.*', 'student.certificates.*', 'student.assignments.*') ? 'active' : '' }}"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Belajar</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('student.assignments.mine') }}">Tugas saya</a></li>
                            <li><a class="dropdown-item" href="{{ route('student.projects.index') }}">Proyek saya</a></li>
                            <li><a class="dropdown-item" href="{{ route('student.transactions.index') }}">Riwayat transaksi</a></li>
                            <li><a class="dropdown-item" href="{{ route('student.premium.index') }}">Paket premium</a></li>
                            <li><a class="dropdown-item" href="{{ route('student.certificates.index') }}">Sertifikat</a></li>
                            <li><a class="dropdown-item" href="{{ route('student.notifications.index') }}">Notifikasi</a></li>
                        </ul>
                    </li>
                @endif
            </ul>

            <div class="dropdown mt-2 mt-lg-0">
                <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-2"></i>{{ $user->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-lg-end">
                    <li><span class="dropdown-item-text small text-secondary">{{ $user->email }}</span></li>
                    <li><hr class="dropdown-divider border-secondary"></li>
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Profil & keamanan</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
