<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">Kategori Kursus</h2></x-slot>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between mb-3">
            <span class="text-secondary">Kelola kategori pembelajaran</span>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>
        </div>
        @if($categories->count())
            <div class="table-responsive card border-secondary" style="background:#101713">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead><tr><th>Nama</th><th>Slug</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td><td class="text-secondary">{{ $category->slug }}</td>
                            <td><span class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-light" href="{{ route('admin.categories.edit',$category) }}"><i class="bi bi-pencil"></i></a>
                                <form class="d-inline" method="POST" action="{{ route('admin.categories.destroy',$category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $categories->links() }}</div>
        @else
            <div class="card border-secondary text-center py-5" style="background:#101713"><i class="bi bi-tags fs-1 text-secondary"></i><p class="text-secondary mt-3">Belum ada kategori.</p></div>
        @endif
    </div>
</x-app-layout>
