<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">{{ isset($lesson) ? 'Edit' : 'Tambah' }} Pelajaran</h2></x-slot>
    <div class="container py-4"><div class="card border-secondary text-white" style="background:#101713;max-width:900px"><div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ isset($lesson) ? route($routePrefix.'.lessons.update',[$course,$lesson]) : route($routePrefix.'.lessons.store',$course) }}">@csrf @if(isset($lesson)) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-7"><label class="form-label">Judul pelajaran</label><input name="title" class="form-control" value="{{ old('title',$lesson->title ?? '') }}" required></div>
                <div class="col-md-5"><label class="form-label">Modul</label><select name="course_module_id" class="form-select" required><option value="">Pilih modul</option>@foreach($course->modules as $module)<option value="{{ $module->id }}" @selected(old('course_module_id',$lesson->course_module_id ?? '')==$module->id)>{{ $module->title }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">Durasi (menit)</label><input type="number" name="duration_minutes" class="form-control" min="0" value="{{ old('duration_minutes',$lesson->duration_minutes ?? 0) }}"></div>
                <div class="col-md-4"><label class="form-label">Urutan</label><input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order',$lesson->sort_order ?? 0) }}"></div>
                <div class="col-md-4 d-flex align-items-end"><div class="form-check mb-2"><input type="checkbox" name="is_free" value="1" class="form-check-input" id="free" @checked(old('is_free',$lesson->is_free ?? false))><label class="form-check-label" for="free">Pelajaran gratis</label></div></div>
                <div class="col-12"><label class="form-label">Materi teks</label><textarea name="content" class="form-control" rows="10">{{ old('content',$lesson->content ?? '') }}</textarea></div>
                <div class="col-12"><hr class="border-secondary"><h3 class="h6">Tambah video ke playlist pelajaran</h3><p class="small text-secondary">Berkas disimpan privat dan hanya dapat diputar siswa terdaftar yang berhak mengakses kursus.</p></div>
                <div class="col-md-6"><label class="form-label" for="video-title">Judul video</label><input id="video-title" name="video_title" class="form-control" value="{{ old('video_title') }}" maxlength="150"></div>
                <div class="col-md-6"><label class="form-label" for="video-duration">Durasi video (detik)</label><input id="video-duration" type="number" name="video_duration_seconds" class="form-control" min="1" max="21600" value="{{ old('video_duration_seconds') }}"></div>
                <div class="col-12"><label class="form-label" for="video-description">Deskripsi video</label><textarea id="video-description" name="video_description" class="form-control" rows="2" maxlength="2000">{{ old('video_description') }}</textarea></div>
                <div class="col-md-6"><label class="form-label" for="video-file">Video MP4/WebM/OGG (maks. 100 MB)</label><input id="video-file" type="file" name="video" class="form-control" accept="video/mp4,video/webm,video/ogg"></div>
                <div class="col-md-6"><label class="form-label" for="video-thumbnail">Thumbnail opsional (JPG/PNG/WebP maks. 5 MB)</label><input id="video-thumbnail" type="file" name="video_thumbnail" class="form-control" accept="image/jpeg,image/png,image/webp"></div>
                @if(isset($lesson) && $lesson->videos->isNotEmpty())
                    <div class="col-12"><h4 class="h6">Playlist video tersimpan</h4>
                        @foreach($lesson->videos as $video)
                            <div class="d-flex justify-content-between align-items-center border border-secondary rounded p-2 mb-2">
                                <span>{{ $video->title }} <small class="text-secondary">({{ gmdate('H:i:s', $video->duration_seconds) }})</small></span>
                                <form method="POST" action="{{ route($routePrefix.'.lessons.videos.destroy', [$course, $lesson, $video]) }}"
                                      onsubmit="return confirm('Hapus video ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
                @unless(isset($lesson))<div class="col-md-6"><label class="form-label">Lampiran</label><input type="file" name="attachments[]" class="form-control" multiple accept=".jpg,.jpeg,.png,.pdf,.txt,.zip"></div>@endunless
            </div>
            @foreach($errors->all() as $error)<div class="text-danger small mt-2">{{ $error }}</div>@endforeach
            <div class="mt-4"><button class="btn btn-success">Simpan Pelajaran</button><a href="{{ route($routePrefix.'.lessons.index',$course) }}" class="btn btn-outline-light">Batal</a></div>
        </form>
    </div></div></div>
</x-app-layout>
