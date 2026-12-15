<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">Manajemen Kursus</h2></x-slot>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between mb-3"><span class="text-secondary">Semua kursus platform</span><a href="{{ route('admin.courses.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Tambah Kursus</a></div>
        @if($courses->count())
            <div class="table-responsive card border-secondary" style="background:#101713"><table class="table table-dark table-hover mb-0 align-middle"><thead><tr><th>Kursus</th><th>Kategori</th><th>Instruktur</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
            @foreach($courses as $course)
                <tr>
                    <td><strong>{{ $course->title }}</strong><br><small class="{{ $course->is_premium ? 'text-warning' : 'text-success' }}">{{ $course->is_premium ? 'Premium' : 'Gratis' }}</small></td>
                    <td>{{ $course->category?->name }}</td>
                    <td>{{ $course->instructor?->name }}</td>
                    <td><span class="badge bg-secondary">{{ ucfirst($course->status) }}</span></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-success" href="{{ route('admin.modules.index', $course) }}">Modul</a>
                        <a class="btn btn-sm btn-outline-success" href="{{ route('admin.lessons.index', $course) }}">Pelajaran &amp; video</a>
                        <a class="btn btn-sm btn-outline-success" href="{{ route('admin.assignments.index', $course) }}">Tugas</a>
                        <a class="btn btn-sm btn-outline-success" href="{{ route('admin.quizzes.index', $course) }}">Kuis &amp; ujian</a>
                        <a class="btn btn-sm btn-outline-success" href="{{ route('admin.projects.manage', $course) }}">Proyek</a>
                        <a class="btn btn-sm btn-outline-light" href="{{ route('admin.courses.edit', $course) }}" aria-label="Edit kursus"><i class="bi bi-pencil"></i></a>
                        <form class="d-inline" method="POST" action="{{ route('admin.courses.destroy', $course) }}" onsubmit="return confirm('Hapus kursus ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" aria-label="Hapus kursus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody></table></div><div class="mt-3">{{ $courses->links() }}</div>
        @else
            <div class="card border-secondary text-center py-5" style="background:#101713"><i class="bi bi-journal-x fs-1 text-secondary"></i><p class="text-secondary mt-3">Belum ada kursus.</p></div>
        @endif
    </div>
</x-app-layout>
