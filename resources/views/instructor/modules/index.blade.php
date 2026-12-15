<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">Modul — {{ $course->title }}</h2></x-slot>
    <div class="container py-4">
        <div class="card border-secondary text-white mb-4" style="background:#101713">
            <div class="card-body">
                <form method="POST" action="{{ route($routePrefix.'.modules.store', $course) }}" class="row g-2">
                    @csrf
                    <div class="col-md-5"><label class="form-label" for="module-title">Judul modul</label><input id="module-title" name="title" class="form-control" maxlength="150" required></div>
                    <div class="col-md-5"><label class="form-label" for="module-description">Deskripsi</label><input id="module-description" name="description" class="form-control" maxlength="3000"></div>
                    <div class="col-md-1"><label class="form-label" for="module-order">Urutan</label><input id="module-order" type="number" name="sort_order" class="form-control" value="{{ $modules->count()+1 }}" min="0" max="1000" required></div>
                    <div class="col-md-1 d-flex align-items-end"><button class="btn btn-success w-100" type="submit">Tambah</button></div>
                </form>
            </div>
        </div>
        <div class="card border-secondary" style="background:#101713">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead><tr><th>Urutan</th><th>Modul</th><th>Pelajaran</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($modules as $module)
                            <tr>
                                <td>{{ $module->sort_order }}</td>
                                <td><strong>{{ $module->title }}</strong><br><small class="text-secondary">{{ $module->description }}</small></td>
                                <td>{{ $module->lessons_count }}</td>
                                <td class="d-flex flex-wrap gap-2">
                                    <a class="btn btn-sm btn-outline-success" href="{{ route($routePrefix.'.lessons.index', $course) }}">Kelola pelajaran</a>
                                    <details>
                                        <summary class="btn btn-sm btn-outline-light">Edit modul</summary>
                                        <form method="POST" action="{{ route($routePrefix.'.modules.update', [$course, $module]) }}" class="border border-secondary rounded p-3 mt-2">
                                            @csrf @method('PUT')
                                            <label class="form-label" for="module-title-{{ $module->id }}">Judul</label>
                                            <input id="module-title-{{ $module->id }}" name="title" class="form-control mb-2" value="{{ $module->title }}" maxlength="150" required>
                                            <label class="form-label" for="module-description-{{ $module->id }}">Deskripsi</label>
                                            <textarea id="module-description-{{ $module->id }}" name="description" class="form-control mb-2" maxlength="3000">{{ $module->description }}</textarea>
                                            <label class="form-label" for="module-order-{{ $module->id }}">Urutan</label>
                                            <input id="module-order-{{ $module->id }}" type="number" name="sort_order" class="form-control mb-2" value="{{ $module->sort_order }}" min="0" max="1000" required>
                                            <button class="btn btn-sm btn-success" type="submit">Simpan</button>
                                        </form>
                                    </details>
                                    <form method="POST" action="{{ route($routePrefix.'.modules.destroy', [$course, $module]) }}" onsubmit="return confirm('Hapus modul beserta pelajaran?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada modul.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
