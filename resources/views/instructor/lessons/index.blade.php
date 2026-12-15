<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">Pelajaran — {{ $course->title }}</h2></x-slot>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route($routePrefix.'.courses.index') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            <a href="{{ route($routePrefix.'.lessons.create',$course) }}" class="btn btn-success btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Pelajaran</a>
        </div>
        @php($lessons = $course->modules->flatMap->lessons)
        @if($lessons->count())
            <div class="card border-secondary" style="background:#101713"><div class="table-responsive"><table class="table table-dark table-hover mb-0 align-middle"><thead><tr><th>Pelajaran</th><th>Modul</th><th>Video</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
                @foreach($lessons as $lesson)<tr><td>{{ $lesson->title }}</td><td>{{ $lesson->module->title }}</td><td>{{ $lesson->videos->count() ?: ($lesson->video_url ? 'Legacy' : 'Tidak ada') }}</td><td><span class="badge {{ $lesson->is_free ? 'bg-success' : 'bg-secondary' }}">{{ $lesson->is_free ? 'Gratis' : 'Premium' }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-success" href="{{ route($routePrefix.'.exercises.index',[$course,$lesson]) }}">Latihan</a> <a class="btn btn-sm btn-outline-light" href="{{ route($routePrefix.'.lessons.edit',[$course,$lesson]) }}"><i class="bi bi-pencil"></i></a><form class="d-inline" method="POST" action="{{ route($routePrefix.'.lessons.destroy',[$course,$lesson]) }}" onsubmit="return confirm('Hapus pelajaran?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>@endforeach
            </tbody></table></div></div>
        @else
            <div class="card border-secondary text-center py-5" style="background:#101713"><i class="bi bi-file-earmark-play fs-1 text-secondary"></i><p class="text-secondary mt-3">Belum ada pelajaran.</p></div>
        @endif
    </div>
</x-app-layout>
