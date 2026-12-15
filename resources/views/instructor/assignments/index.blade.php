<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">Tugas — {{ $course->title }}</h2></x-slot>
    <div class="container py-4">
        <div class="card border-secondary text-white mb-4" style="background:#101713">
            <div class="card-body">
                <form method="POST" action="{{ route($routePrefix.'.store', $course) }}" class="row g-3">
                    @csrf
                    <div class="col-md-4"><label class="form-label" for="new-assignment-title">Judul tugas</label><input id="new-assignment-title" name="title" class="form-control" maxlength="150" required></div>
                    <div class="col-md-4"><label class="form-label" for="new-assignment-due">Tenggat</label><input id="new-assignment-due" name="due_at" type="datetime-local" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label" for="new-assignment-score">Nilai maksimal</label><input id="new-assignment-score" type="number" name="max_score" class="form-control" value="100" min="1" max="1000" required></div>
                    <div class="col-12"><label class="form-label" for="new-assignment-description">Deskripsi dan instruksi</label><textarea id="new-assignment-description" name="description" class="form-control" rows="4" maxlength="5000" required></textarea></div>
                    <div class="col-12"><button class="btn btn-success" type="submit">Buat tugas</button></div>
                </form>
            </div>
        </div>
        <div class="row g-3">
            @forelse($assignments as $assignment)
                <div class="col-md-6">
                    <article class="card border-secondary text-white h-100" style="background:#101713">
                        <div class="card-body">
                            <h3 class="h5">{{ $assignment->title }}</h3>
                            <p class="text-secondary">{{ Str::limit($assignment->description, 300) }}</p>
                            <small class="text-secondary">{{ $assignment->submissions_count }} pengumpulan · Maks. {{ $assignment->max_score }}</small>
                            @if($assignment->due_at)
                                <small class="text-secondary d-block">Tenggat: {{ $assignment->due_at->format('d M Y H:i') }}</small>
                            @endif
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <a class="btn btn-sm btn-outline-success" href="{{ route($routePrefix.'.submissions', [$course, $assignment]) }}">Periksa pengumpulan</a>
                                @if($assignment->submissions_count === 0)
                                    <details>
                                        <summary class="btn btn-sm btn-outline-light">Edit</summary>
                                        <form method="POST" action="{{ route($routePrefix.'.update', [$course, $assignment]) }}" class="border border-secondary rounded p-3 mt-2">
                                            @csrf @method('PUT')
                                            <label class="form-label" for="title-{{ $assignment->id }}">Judul</label>
                                            <input id="title-{{ $assignment->id }}" name="title" class="form-control mb-2" value="{{ $assignment->title }}" maxlength="150" required>
                                            <label class="form-label" for="description-{{ $assignment->id }}">Deskripsi</label>
                                            <textarea id="description-{{ $assignment->id }}" name="description" class="form-control mb-2" rows="4" maxlength="5000" required>{{ $assignment->description }}</textarea>
                                            <label class="form-label" for="due-{{ $assignment->id }}">Tenggat</label>
                                            <input id="due-{{ $assignment->id }}" name="due_at" type="datetime-local" class="form-control mb-2" value="{{ $assignment->due_at?->format('Y-m-d\\TH:i') }}">
                                            <label class="form-label" for="score-{{ $assignment->id }}">Nilai maksimal</label>
                                            <input id="score-{{ $assignment->id }}" name="max_score" type="number" class="form-control mb-2" value="{{ $assignment->max_score }}" min="1" max="1000" required>
                                            <button class="btn btn-sm btn-success" type="submit">Simpan perubahan</button>
                                        </form>
                                    </details>
                                    <form method="POST" action="{{ route($routePrefix.'.destroy', [$course, $assignment]) }}" onsubmit="return confirm('Hapus tugas ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                    </form>
                                @else
                                    <span class="small text-secondary align-self-center">Perubahan dikunci setelah ada pengumpulan.</span>
                                @endif
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12"><div class="empty-state"><p class="text-secondary mb-0">Belum ada tugas.</p></div></div>
            @endforelse
        </div>
    </div>
</x-app-layout>
