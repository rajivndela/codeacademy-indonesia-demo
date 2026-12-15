<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <p class="small text-success fw-semibold text-uppercase mb-1">Area pengajaran</p>
                <h2 class="h4 mb-0 text-white">Dashboard Instruktur</h2>
            </div>
            <a href="{{ route('instructor.courses.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Buat kursus</a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="row g-3">
            <div class="col-sm-6 col-xl-4">
                <div class="card h-100 text-white" style="background:#101713">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="feature-icon"><i class="bi bi-journal-code"></i></span>
                        <div><small class="text-secondary">Total kursus</small><h3 class="h3 text-success mb-0">{{ $totalCourses }}</h3></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div class="card h-100 text-white" style="background:#101713">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="feature-icon"><i class="bi bi-broadcast"></i></span>
                        <div><small class="text-secondary">Kursus dipublikasikan</small><h3 class="h3 text-success mb-0">{{ $publishedCourses }}</h3></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div class="card h-100 text-white" style="background:#101713">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="feature-icon"><i class="bi bi-people"></i></span>
                        <div><small class="text-secondary">Siswa unik</small><h3 class="h3 text-success mb-0">{{ $totalStudents }}</h3></div>
                    </div>
                </div>
            </div>
        </div>

        <section class="mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <div>
                    <p class="section-eyebrow mb-1">Ringkasan kelas</p>
                    <h3 class="h4 fw-bold mb-0">Kursus terbaru</h3>
                </div>
                <a href="{{ route('instructor.courses.index') }}" class="btn btn-outline-light btn-sm">Kelola semua kursus</a>
            </div>

            @if($courses->isNotEmpty())
                <div class="card text-white" style="background:#101713">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Kursus</th><th>Siswa</th><th>Status</th><th>Aksi</th></tr></thead>
                            <tbody>
                                @foreach($courses as $course)
                                    <tr>
                                        <td>
                                            <strong>{{ $course->title }}</strong>
                                            <small class="d-block text-secondary">{{ $course->category?->name ?? 'Tanpa kategori' }}</small>
                                        </td>
                                        <td>{{ $course->enrollments_count }}</td>
                                        <td><span class="badge {{ $course->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($course->status) }}</span></td>
                                        <td><a class="btn btn-sm btn-outline-success" href="{{ route('instructor.modules.index', $course) }}">Kelola materi <i class="bi bi-arrow-right ms-1"></i></a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-journal-plus fs-1 text-success"></i>
                    <h4 class="h5 fw-bold mt-3">Buat kursus pertamamu</h4>
                    <p class="text-secondary">Tambahkan materi, tugas, dan kuis agar siswa dapat mulai belajar.</p>
                    <a href="{{ route('instructor.courses.create') }}" class="btn btn-success">Buat kursus</a>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
