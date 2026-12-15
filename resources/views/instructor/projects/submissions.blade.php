<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="small text-success fw-semibold text-uppercase mb-1">Penilaian proyek</p>
            <h2 class="h4 mb-0 text-white">{{ $project->title }}</h2>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="card border-secondary text-white mb-4" style="background:#101713">
            <div class="card-body">
                <h3 class="h6">Rubrik penilaian</h3>
                <p class="text-secondary mb-0">{!! nl2br(e($project->rubric)) !!}</p>
            </div>
        </div>

        <div class="card border-secondary" style="background:#101713">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr><th>Siswa</th><th>Hasil proyek</th><th>Nilai</th><th>Penilaian</th></tr>
                    </thead>
                    <tbody>
                        @forelse($submissions as $submission)
                            <tr>
                                <td>
                                    {{ $submission->user->name }}
                                    <small class="text-secondary d-block">{{ $submission->submitted_at?->format('d M Y H:i') }}</small>
                                    @if($project->due_at && $submission->submitted_at?->isAfter($project->due_at))
                                        <span class="badge text-bg-warning mt-1">Terlambat</span>
                                    @endif
                                </td>
                                <td>
                                    <p class="small mb-2">{{ $submission->answer ?: 'Tidak ada catatan tambahan.' }}</p>
                                    @if($submission->project_url)
                                        <a href="{{ $submission->project_url }}" target="_blank" rel="noopener noreferrer"
                                           class="d-block small text-success">Buka tautan proyek</a>
                                    @endif
                                    @if($submission->file_path)
                                        <a href="{{ route($routePrefix.'.submissions.download', [$course, $project, $submission]) }}"
                                           class="small text-success">Unduh lampiran</a>
                                    @endif
                                </td>
                                <td>{{ $submission->score === null ? 'Belum dinilai' : $submission->score.'/'.$project->max_score }}</td>
                                <td style="min-width:320px">
                                    <form method="POST" action="{{ route($routePrefix.'.submissions.grade', [$course, $project, $submission]) }}">
                                        @csrf
                                        <label class="form-label small" for="score-{{ $submission->id }}">Nilai</label>
                                        <input id="score-{{ $submission->id }}" type="number" name="score"
                                               class="form-control form-control-sm mb-2" min="0"
                                               max="{{ $project->max_score }}" value="{{ $submission->score }}" required>
                                        <label class="form-label small" for="feedback-{{ $submission->id }}">Feedback</label>
                                        <textarea id="feedback-{{ $submission->id }}" name="feedback"
                                                  class="form-control form-control-sm mb-2" rows="2" required>{{ $submission->feedback }}</textarea>
                                        <button class="btn btn-sm btn-success" type="submit">Simpan penilaian</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada pengumpulan proyek.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $submissions->links() }}</div>
    </div>
</x-app-layout>
