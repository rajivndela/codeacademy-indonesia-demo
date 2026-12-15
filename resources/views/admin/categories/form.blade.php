<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">{{ isset($category) ? 'Edit' : 'Tambah' }} Kategori</h2></x-slot>
    <div class="container py-4">
        <div class="card border-secondary text-white" style="background:#101713;max-width:720px">
            <div class="card-body">
                <form method="POST" action="{{ isset($category) ? route('admin.categories.update',$category) : route('admin.categories.store') }}">
                    @csrf @if(isset($category)) @method('PUT') @endif
                    <div class="mb-3"><label class="form-label">Nama kategori</label><input name="name" class="form-control" value="{{ old('name',$category->name ?? '') }}" required>@error('name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="4">{{ old('description',$category->description ?? '') }}</textarea></div>
                    <div class="form-check mb-4"><input type="checkbox" class="form-check-input" name="is_active" value="1" id="active" {{ old('is_active',$category->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label" for="active">Aktif</label></div>
                    <button class="btn btn-success">Simpan</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-light">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
