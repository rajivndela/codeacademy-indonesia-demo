<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0 text-white">Pengumpulan — {{ $assignment->title }}</h2>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="card border-secondary" style="background:#101713">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead>
                        <tr><th>Siswa</th><th>Jawaban dan lampiran</th><th>Nilai</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($submissions as $submission)
                            <tr>
                                <td>
                                    {{ $submission->user?->name }}
                                    @if($assignment->due_at && $submission->submitted_at?->isAfter($assignment->due_at))
                                        <span class="badge text-bg-warning d-block mt-1">Terlambat</span>
                                    @endif
                                    <small class="text-secondary d-block">{{ $submission->submitted_at?->format('d M Y H:i') }}</small>
                                </td>
                                <td>
                                    <div class="small">{{ Str::limit($submission->answer, 200) ?: 'Tidak ada jawaban teks.' }}</div>
                                    @if($submission->file_path)
                                        <a href="{{ route($routePrefix.'.submissions.download', [$course, $assignment, $submission]) }}"
                                           class="small text-success">Unduh file</a>
                                    @endif
                                </td>
                                <td>{{ $submission->score ?? '-' }}/{{ $assignment->max_score }}</td>
                                <td>
                                    <form method="POST" action="{{ route($routePrefix.'.grade', [$course, $assignment, $submission]) }}">
                                        @csrf
                                        <div class="d-flex gap-2">
                                            <input type="number" name="score" class="form-control form-control-sm"
                                                   min="0" max="{{ $assignment->max_score }}" value="{{ $submission->score }}"
                                                   aria-label="Nilai" style="width:100px">
                                            <input name="feedback" class="form-control form-control-sm"
                                                   value="{{ $submission->feedback }}" placeholder="Feedback"
                                                   aria-label="Feedback">
                                            <button class="btn btn-sm btn-success" type="submit">Simpan</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada pengumpulan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        {{ $submissions->links() }}
    </div>
</x-app-layout>
