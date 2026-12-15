<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="small text-success fw-semibold text-uppercase mb-1">Praktik mandiri</p>
            <h2 class="h4 mb-0 text-white">Proyek saya</h2>
        </div>
    </x-slot>

    <div class="container py-4">
        @forelse($projects as $project)
            @php($submission = $project->submissions->first())
            <article class="card border-secondary text-white mb-4" style="background:#101713">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between gap-3">
                        <div>
                            <span class="badge rounded-pill border border-success-subtle text-success">{{ $project->course->category?->name }}</span>
                            <a href="{{ route('courses.show', $project->course) }}" class="small text-success ms-2">{{ $project->course->title }}</a>
                            <h3 class="h5 mt-2">{{ $project->title }}</h3>
                            <p class="text-secondary">{{ $project->description }}</p>
                        </div>
                        <span class="badge {{ $submission?->reviewed_at ? 'bg-success' : ($submission ? 'bg-warning text-dark' : 'bg-secondary') }} align-self-start">
                            {{ $submission?->reviewed_at ? 'Sudah dinilai' : ($submission ? 'Menunggu penilaian' : 'Belum dikumpulkan') }}
                        </span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <h4 class="h6">Tujuan</h4>
                            <p class="small text-secondary">{{ $project->objective }}</p>
                            <h4 class="h6">Persyaratan</h4>
                            <p class="small text-secondary">{!! nl2br(e($project->requirements)) !!}</p>
                            @if($project->tools)
                                <h4 class="h6">Tools</h4>
                                <p class="small text-secondary">{!! nl2br(e($project->tools)) !!}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h4 class="h6">Langkah pengerjaan</h4>
                            <p class="small text-secondary">{!! nl2br(e($project->instructions)) !!}</p>
                            @if($project->starter_files)
                                <h4 class="h6">Starter files / bahan awal</h4>
                                <p class="small text-secondary">{!! nl2br(e($project->starter_files)) !!}</p>
                            @endif
                        </div>
                    </div>

                    <div class="border-top border-secondary pt-3 mt-2">
                        <h4 class="h6">Rubrik penilaian · Maks. {{ $project->max_score }} poin</h4>
                        <p class="small text-secondary mb-0">{!! nl2br(e($project->rubric)) !!}</p>
                        @if($project->due_at)
                            <small class="text-secondary d-block mt-2">Tenggat: {{ $project->due_at->format('d M Y H:i') }}</small>
                        @endif
                    </div>

                    @if($submission)
                        <div class="alert border-success text-white mt-3 mb-0" style="background:#080B0A">
                            <strong>Pengumpulan terakhir:</strong> {{ $submission->submitted_at?->format('d M Y H:i') }}
                            <br><strong>Nilai:</strong> {{ $submission->score === null ? 'Belum dinilai' : $submission->score.'/'.$project->max_score }}
                            @if($submission->feedback)
                                <br><strong>Feedback instruktur:</strong> {{ $submission->feedback }}
                            @endif
                            @if($submission->project_url)
                                <br><a href="{{ $submission->project_url }}" target="_blank" rel="noopener noreferrer">Lihat tautan yang dikumpulkan</a>
                            @endif
                            @if($submission->file_path)
                                <br><a href="{{ route('student.projects.download', [$project->course, $project]) }}">Unduh lampiran yang dikumpulkan</a>
                            @endif
                        </div>
                    @endif

                    @if($project->due_at?->isPast())
                        <div class="alert alert-warning mt-3 mb-0">Tenggat proyek telah lewat; pengumpulan tetap diizinkan dan ditandai terlambat oleh instruktur.</div>
                    @endif

                    <form method="POST" enctype="multipart/form-data"
                          action="{{ route('student.projects.submit', [$project->course, $project]) }}" class="mt-3">
                        @csrf
                        <label class="form-label" for="answer-{{ $project->id }}">Catatan pengumpulan</label>
                        <textarea id="answer-{{ $project->id }}" name="answer" class="form-control mb-2" rows="3"
                                  maxlength="20000" placeholder="Jelaskan hasil dan keputusan implementasi"
                        >{{ old('answer', $submission?->answer) }}</textarea>
                        <label class="form-label" for="url-{{ $project->id }}">Tautan demo atau repository (opsional)</label>
                        <input id="url-{{ $project->id }}" type="url" name="project_url" class="form-control mb-2"
                               maxlength="2048" value="{{ old('project_url', $submission?->project_url) }}">
                        <label class="form-label" for="file-{{ $project->id }}">Lampiran PDF, ZIP, TXT, JPG, atau PNG (maks. 10 MB)</label>
                        <input id="file-{{ $project->id }}" type="file" name="file" class="form-control mb-2"
                               accept=".pdf,.zip,.txt,.jpg,.jpeg,.png">
                        <button class="btn btn-success" type="submit">{{ $submission ? 'Perbarui pengumpulan' : 'Kumpulkan proyek' }}</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <h3 class="h5 text-white">Belum ada proyek tersedia</h3>
                <p class="text-secondary mb-3">Proyek akhir akan tampil setelah kursus diikuti dan instruktur menerbitkannya.</p>
                <a class="btn btn-success" href="{{ route('courses.index') }}">Jelajahi kursus</a>
            </div>
        @endforelse

        @if($projects->hasPages())
            <div class="mt-3">{{ $projects->links() }}</div>
        @endif
    </div>
</x-app-layout>
