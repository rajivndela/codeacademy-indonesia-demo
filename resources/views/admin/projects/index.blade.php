<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="small text-success fw-semibold text-uppercase mb-1">Administrasi akademik</p>
            <h2 class="h4 mb-0 text-white">Proyek akhir</h2>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="card border-secondary" style="background:#101713">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead><tr><th>Kursus</th><th>Instruktur</th><th>Jumlah proyek</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($courses as $course)
                            <tr>
                                <td>{{ $course->title }}</td>
                                <td>{{ $course->instructor?->name ?? 'Belum ditetapkan' }}</td>
                                <td>{{ $course->projects_count }}</td>
                                <td>
                                    <a class="btn btn-sm btn-outline-success"
                                       href="{{ route('admin.projects.manage', $course) }}">Kelola proyek</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada kursus.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $courses->links() }}</div>
    </div>
</x-app-layout>
