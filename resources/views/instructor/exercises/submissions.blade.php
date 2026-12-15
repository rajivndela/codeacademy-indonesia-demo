<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">Pengumpulan latihan — {{ $exercise->title }}</h2></x-slot>

    <div class="container-fluid py-4">
        <a href="{{ route($routePrefix.'.exercises.index', [$course, $lesson]) }}" class="btn btn-outline-light btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke latihan
        </a>
        <div class="card border-secondary" style="background:#101713">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead><tr><th>Siswa</th><th>Kode</th><th>Status dan nilai</th><th>Penilaian</th></tr></thead>
                    <tbody>
                        @forelse($submissions as $submission)
                            <tr>
                                <td>
                                    {{ $submission->user?->name }}
                                    <small class="d-block text-secondary">{{ $submission->created_at->format('d M Y H:i') }}</small>
                                </td>
                                <td><details><summary>Lihat kode</summary><pre class="bg-black text-light rounded p-3 mt-2"><code>{{ $submission->code }}</code></pre></details></td>
                                <td>{{ str_replace('_', ' ', ucfirst($submission->status)) }} @if($submission->score !== null) · {{ $submission->score }}/100 @endif</td>
                                <td>
                                    <form method="POST" action="{{ route($routePrefix.'.exercises.grade', [$course, $lesson, $exercise, $submission]) }}">
                                        @csrf
                                        <div class="d-flex flex-wrap gap-2">
                                            <select name="status" class="form-select form-select-sm" aria-label="Status penilaian">
                                                <option value="accepted" @selected($submission->status === 'accepted')>Diterima</option>
                                                <option value="needs_revision" @selected($submission->status === 'needs_revision')>Perlu revisi</option>
                                            </select>
                                            <input name="score" type="number" min="0" max="100" class="form-control form-control-sm"
                                                   value="{{ $submission->score }}" placeholder="Nilai" aria-label="Nilai">
                                            <input name="feedback" class="form-control form-control-sm" value="{{ $submission->feedback }}"
                                                   maxlength="3000" placeholder="Feedback" aria-label="Feedback">
                                            <button class="btn btn-sm btn-success" type="submit">Simpan</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada pengumpulan latihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        {{ $submissions->links() }}
    </div>
</x-app-layout>
