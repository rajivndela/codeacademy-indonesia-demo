<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">{{ $lesson->title }}</h2></x-slot>
    <div class="container-fluid py-4">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="card border-secondary" style="background:#101713">
                    <div class="card-body">
                        <h6 class="text-success">Daftar Pelajaran</h6>
                        @foreach($course->modules as $module)
                            <div class="mt-3">
                                <small class="text-secondary">{{ $module->title }}</small>
                                @foreach($module->lessons as $item)
                                    <a href="{{ route('student.learning.lesson',[$course,$item]) }}" class="d-flex justify-content-between text-decoration-none py-2 {{ $item->id === $lesson->id ? 'text-success' : 'text-light' }}">
                                        <span>{{ $item->title }}</span>
                                        @if($progress->get($item->id)?->is_completed)<i class="bi bi-check-circle-fill text-success"></i>@endif
                                    </a>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="card border-secondary text-white" style="background:#101713">
                    <div class="card-body">
                        @foreach($lesson->videos as $video)
                            @php($watchProgress = $video->watchProgress->first())
                            <section class="mb-4">
                                @if($video->thumbnail_path)
                                    <img class="img-fluid rounded mb-3"
                                         src="{{ route('student.learning.video.thumbnail', [$course, $lesson, $video]) }}"
                                         alt="Thumbnail {{ $video->title }}" loading="lazy">
                                @endif
                                <h2 class="h5">{{ $video->title }}</h2>
                                @if($video->description)
                                    <p class="text-secondary">{{ $video->description }}</p>
                                @endif
                                <video class="w-100 rounded" controls preload="metadata" controlsList="nodownload"
                                       data-progress-url="{{ route('student.learning.video.progress', [$course, $lesson, $video]) }}"
                                       data-resume-seconds="{{ $watchProgress?->position_seconds ?? 0 }}"
                                       data-duration-seconds="{{ $video->duration_seconds }}">
                                    <source src="{{ route('student.learning.video', [$course, $lesson, $video]) }}"
                                            type="{{ $video->mime_type }}">
                                    Browser Anda tidak mendukung pemutar video.
                                </video>
                                @if($watchProgress?->completed_at)
                                    <small class="text-success d-block mt-1">Video selesai ditonton.</small>
                                @endif
                            </section>
                        @endforeach
                        @if($lesson->videos->isEmpty() && $lesson->video_url)
                            <video class="w-100 rounded mb-4" controls preload="metadata" controlsList="nodownload">
                                <source src="{{ asset('storage/'.ltrim($lesson->video_url, '/')) }}">
                                Browser Anda tidak mendukung pemutar video.
                            </video>
                        @endif
                        <div id="videoProgressNotice" class="small text-warning mb-3" role="status" aria-live="polite"></div>
                        @if($lesson->content)
                            <article class="lh-lg">{!! Str::markdown($lesson->content, ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}</article>
                        @else
                            <div class="text-center py-5 text-secondary"><i class="bi bi-file-earmark-text fs-1"></i><p class="mt-3">Materi pelajaran belum ditambahkan.</p></div>
                        @endif
                        @if($lesson->attachments->count())
                            <div class="mt-4"><h6>Lampiran</h6>@foreach($lesson->attachments as $attachment)<a class="btn btn-sm btn-outline-light me-2 mb-2" href="{{ route('student.learning.attachment',[$course,$attachment]) }}"><i class="bi bi-download me-1"></i>{{ $attachment->name }}</a>@endforeach</div>
                        @endif
                        @if($lesson->exercises->isNotEmpty())
                            <section class="mt-5">
                                <h2 class="h4 text-success">Latihan praktik</h2>
                                <p class="text-secondary">Kirim pekerjaan untuk ditinjau instruktur. Status selesai hanya diberikan setelah instruktur menerima jawaban.</p>
                                @foreach($lesson->exercises as $exercise)
                                    @php($latestSubmission = $exercise->submissions->first())
                                    @php($acceptedSubmission = $exercise->submissions->firstWhere('status', 'accepted'))
                                    <article class="card border-secondary text-white mb-4" style="background:#080B0A">
                                        <div class="card-body">
                                            <div class="d-flex flex-wrap justify-content-between gap-2">
                                                <h3 class="h5 mb-0">{{ $exercise->title }}</h3>
                                                <span class="badge text-bg-secondary">{{ ucfirst($exercise->difficulty) }} · {{ strtoupper($exercise->language) }}</span>
                                            </div>
                                            <p class="text-secondary mt-2">{{ $exercise->description }}</p>
                                            <div class="mb-3">{!! Str::markdown($exercise->instructions, ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}</div>
                                            @if($exercise->hint)
                                                <details class="mb-3"><summary class="text-success">Petunjuk</summary><p class="mt-2 mb-0">{{ $exercise->hint }}</p></details>
                                            @endif
                                            @if($latestSubmission)
                                                <div class="alert {{ $acceptedSubmission ? 'alert-success' : 'alert-secondary' }} py-2">
                                                    Status: {{ $acceptedSubmission ? 'Selesai dan diterima' : ($latestSubmission->status === 'needs_revision' ? 'Perlu revisi' : 'Menunggu penilaian') }}
                                                    @if($latestSubmission->score !== null) · Nilai {{ $latestSubmission->score }}/100 @endif
                                                    @if($latestSubmission->feedback)<div>{{ $latestSubmission->feedback }}</div>@endif
                                                </div>
                                            @endif
                                            <form method="POST" action="{{ route('student.exercises.submit', [$course, $lesson, $exercise]) }}"
                                                  class="exercise-form" data-language="{{ $exercise->language }}"
                                                  data-run-url="{{ route('student.exercises.run', [$course, $lesson, $exercise]) }}">
                                                @csrf
                                                <textarea class="exercise-code-source d-none" name="code">{{ old('code', $latestSubmission?->status === 'needs_revision' ? $latestSubmission->code : $exercise->starter_code) }}</textarea>
                                                <div class="exercise-editor border border-secondary rounded mb-2" style="height:300px"></div>
                                                <div class="d-flex flex-wrap gap-2">
                                                    <button type="button" class="btn btn-sm btn-outline-success exercise-run">Run / Preview</button>
                                                    <button type="button" class="btn btn-sm btn-outline-light exercise-reset">Reset</button>
                                                    <button type="submit" class="btn btn-sm btn-success">Kirim untuk dinilai</button>
                                                </div>
                                                <pre class="exercise-output alert alert-dark border-secondary text-light mt-3 d-none" style="white-space:pre-wrap"></pre>
                                                <iframe class="exercise-preview border rounded mt-2 d-none" title="Pratinjau latihan"
                                                        sandbox="allow-scripts" style="width:100%;height:280px;background:white"></iframe>
                                            </form>
                                            @if($acceptedSubmission && $exercise->solution)
                                                <details class="mt-3"><summary class="text-success">Lihat pembahasan solusi</summary>
                                                    <pre class="bg-dark text-light rounded p-3 mt-2"><code>{{ $exercise->solution }}</code></pre>
                                                </details>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </section>
                        @endif
                        <form method="POST" action="{{ route('student.learning.complete',[$course,$lesson]) }}" class="mt-4">@csrf<button class="btn btn-success"><i class="bi bi-check2-circle me-1"></i>Tandai Selesai & Lanjut</button></form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @vite('resources/js/exercise-editor.js')
</x-app-layout>
