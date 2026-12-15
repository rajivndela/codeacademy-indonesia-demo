<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">Latihan — {{ $lesson->title }}</h2></x-slot>

    <div class="container py-4">
        <a href="{{ route($routePrefix.'.lessons.index', $course) }}" class="btn btn-outline-light btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke pelajaran
        </a>

        <section class="card border-secondary text-white mb-4" style="background:#101713">
            <div class="card-body">
                <h3 class="h5">{{ $editing ? 'Edit latihan' : 'Buat latihan interaktif' }}</h3>
                <form method="POST" action="{{ $editing ? route($routePrefix.'.exercises.update', [$course, $lesson, $editing]) : route($routePrefix.'.exercises.store', [$course, $lesson]) }}">
                    @csrf
                    @if($editing) @method('PUT') @endif
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="exercise-title">Judul</label>
                            <input id="exercise-title" name="title" class="form-control" maxlength="150"
                                   value="{{ old('title', $editing?->title) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="exercise-language">Bahasa</label>
                            <select id="exercise-language" name="language" class="form-select" required>
                                @foreach(['html', 'css', 'javascript', 'php', 'python'] as $language)
                                    <option value="{{ $language }}" @selected(old('language', $editing?->language) === $language)>{{ strtoupper($language) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="exercise-description">Deskripsi</label>
                            <textarea id="exercise-description" name="description" class="form-control" rows="2" maxlength="3000" required>{{ old('description', $editing?->description) }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="exercise-difficulty">Tingkat kesulitan</label>
                            <select id="exercise-difficulty" name="difficulty" class="form-select" required>
                                @foreach(['beginner' => 'Pemula', 'intermediate' => 'Menengah', 'advanced' => 'Lanjut'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('difficulty', $editing?->difficulty ?? 'beginner') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="exercise-instructions">Instruksi praktik (mendukung Markdown)</label>
                            <textarea id="exercise-instructions" name="instructions" class="form-control" rows="5" maxlength="5000" required>{{ old('instructions', $editing?->instructions) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="exercise-starter">Starter code</label>
                            <textarea id="exercise-starter" name="starter_code" class="form-control font-monospace" rows="8" maxlength="20000" required>{{ old('starter_code', $editing?->starter_code) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="exercise-hint">Petunjuk</label>
                            <textarea id="exercise-hint" name="hint" class="form-control" rows="3" maxlength="2000">{{ old('hint', $editing?->hint) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="exercise-solution">Solusi (baru terbuka setelah jawaban diterima)</label>
                            <textarea id="exercise-solution" name="solution" class="form-control font-monospace" rows="3" maxlength="20000">{{ old('solution', $editing?->solution) }}</textarea>
                        </div>
                    </div>
                    @foreach($errors->all() as $error)<p class="text-danger small mt-2 mb-0">{{ $error }}</p>@endforeach
                    <div class="d-flex gap-2 mt-3">
                        <button class="btn btn-success" type="submit">{{ $editing ? 'Simpan perubahan' : 'Buat latihan' }}</button>
                        @if($editing)<a class="btn btn-outline-light" href="{{ route($routePrefix.'.exercises.index', [$course, $lesson]) }}">Batal</a>@endif
                    </div>
                </form>
            </div>
        </section>

        <section class="card border-secondary" style="background:#101713">
            <div class="card-header border-secondary text-white">Latihan yang tersedia</div>
            <div class="list-group list-group-flush">
                @forelse($exercises as $exercise)
                    <div class="list-group-item bg-transparent text-white border-secondary">
                        <div class="d-flex flex-wrap justify-content-between gap-3">
                            <div>
                                <strong>{{ $exercise->title }}</strong>
                                <div class="small text-secondary">{{ strtoupper($exercise->language) }} · {{ ucfirst($exercise->difficulty) }} · {{ $exercise->submissions_count }} pengumpulan</div>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a class="btn btn-sm btn-outline-success" href="{{ route($routePrefix.'.exercises.submissions', [$course, $lesson, $exercise]) }}">Periksa jawaban</a>
                                <a class="btn btn-sm btn-outline-light" href="{{ route($routePrefix.'.exercises.index', [$course, $lesson, 'edit' => $exercise->id]) }}">Edit</a>
                                <form method="POST" action="{{ route($routePrefix.'.exercises.destroy', [$course, $lesson, $exercise]) }}"
                                      onsubmit="return confirm('Hapus latihan dan pengumpulannya?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-secondary text-center py-4 mb-0">Belum ada latihan untuk pelajaran ini.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>
