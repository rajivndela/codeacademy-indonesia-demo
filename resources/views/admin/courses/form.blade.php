<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">{{ isset($course) ? 'Edit' : 'Tambah' }} Kursus</h2></x-slot>
    <div class="container py-4"><div class="card border-secondary text-white" style="background:#101713;max-width:800px"><div class="card-body">
        <form method="POST" action="{{ isset($course) ? route('admin.courses.update',$course) : route('admin.courses.store') }}">@csrf @if(isset($course)) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-8"><label class="form-label">Judul</label><input name="title" class="form-control" value="{{ old('title',$course->title ?? '') }}" required></div>
                <div class="col-md-4"><label class="form-label">Kategori</label><select name="category_id" class="form-select" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$course->category_id ?? '')==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label">Instruktur</label><select name="instructor_id" class="form-select" required><option value="">Pilih instruktur</option>@foreach($instructors as $instructor)<option value="{{ $instructor->id }}" @selected(old('instructor_id',$course->instructor_id ?? '')==$instructor->id)>{{ $instructor->name }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">Tingkat</label><select name="level" class="form-select">@foreach(['pemula','menengah','lanjut'] as $level)<option @selected(old('level',$course->level ?? 'pemula')==$level)>{{ $level }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label">Durasi (menit)</label><input type="number" name="duration_minutes" class="form-control" min="0" value="{{ old('duration_minutes',$course->duration_minutes ?? 0) }}"></div>
                <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="5" required>{{ old('description',$course->description ?? '') }}</textarea></div>
                <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['draft','published','archived'] as $status)<option @selected(old('status',$course->status ?? 'draft')==$status)>{{ $status }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">Harga</label><input type="number" step="0.01" name="price" class="form-control" min="0" value="{{ old('price',$course->price ?? 0) }}"></div>
                <div class="col-md-4 d-flex align-items-end"><div class="form-check mb-2"><input type="checkbox" name="is_premium" value="1" class="form-check-input" id="premium" @checked(old('is_premium',$course->is_premium ?? false))><label class="form-check-label" for="premium">Kursus premium</label></div></div>
            </div>
            @foreach($errors->all() as $error)<div class="text-danger small mt-2">{{ $error }}</div>@endforeach
            <div class="mt-4"><button class="btn btn-success">Simpan Kursus</button><a href="{{ route('admin.courses.index') }}" class="btn btn-outline-light">Batal</a></div>
        </form>
    </div></div></div>
</x-app-layout>
