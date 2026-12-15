<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0 text-white">{{ $course ? 'Tugas — '.$course->title : 'Tugas saya' }}</h2>
    </x-slot>

    <div class="container py-4">
        @forelse($assignments as $assignment)
            @php($submission = $assignment->submissions->first())
            @php($assignmentCourse = $course ?? $assignment->course)
            <section class="card border-secondary text-white mb-3" style="background:#101713">
                <div class="card-body">
                    <h3 class="h5">{{ $assignment->title }}</h3>
                    @unless($course)
                        <a class="small text-success" href="{{ route('courses.show', $assignmentCourse) }}">{{ $assignmentCourse->title }}</a>
                    @endunless
                    <p class="text-secondary">{{ $assignment->description }}</p>
                    <small class="text-secondary">
                        Maksimal {{ $assignment->max_score }} poin
                        @if($assignment->due_at)
                            · Tenggat {{ $assignment->due_at->format('d M Y H:i') }}
                        @endif
                    </small>

                    @if($assignment->due_at?->isPast())
                        <div class="alert alert-warning mt-3 mb-0">
                            Tenggat telah lewat. Pengumpulan tetap diizinkan dan akan ditandai terlambat.
                        </div>
                    @endif

                    @if($submission)
                        <div class="alert border-success text-white mt-3" style="background:#080B0A">
                            <strong>Dikumpulkan:</strong> {{ $submission->submitted_at?->format('d M Y H:i') }}
                            @if($assignment->due_at && $submission->submitted_at?->isAfter($assignment->due_at))
                                <span class="badge text-bg-warning ms-2">Terlambat</span>
                            @endif
                            <br>
                            <span>Nilai: {{ $submission->score ?? 'Belum dinilai' }}{{ $submission->score !== null ? '/'.$assignment->max_score : '' }}</span>
                            @if($submission->feedback)
                                <br><span>Feedback: {{ $submission->feedback }}</span>
                            @endif
                            @if($submission->file_path)
                                <br>
                                <a class="link-success" href="{{ route('student.assignments.download', [$assignmentCourse, $assignment]) }}">
                                    Unduh file yang dikumpulkan
                                </a>
                            @endif
                        </div>
                    @endif

                    <form method="POST" enctype="multipart/form-data"
                          action="{{ route('student.assignments.submit', [$assignmentCourse, $assignment]) }}" class="mt-3">
                        @csrf
                        <label class="form-label" for="answer-{{ $assignment->id }}">Jawaban teks</label>
                        <textarea id="answer-{{ $assignment->id }}" name="answer" class="form-control mb-2" rows="4"
                                  placeholder="Tuliskan jawaban tugas">{{ old('answer', $submission?->answer) }}</textarea>
                        <label class="form-label" for="file-{{ $assignment->id }}">Lampiran (PDF, ZIP, TXT, JPG, PNG; maks. 10 MB)</label>
                        <input id="file-{{ $assignment->id }}" type="file" name="file" class="form-control mb-2"
                               accept=".pdf,.zip,.txt,.jpg,.jpeg,.png">
                        <button class="btn btn-success" type="submit">
                            {{ $submission ? 'Perbarui Pengumpulan' : 'Kumpulkan Tugas' }}
                        </button>
                    </form>
                </div>
            </section>
        @empty
            <div class="card border-secondary text-center py-5" style="background:#101713">
                <p class="text-secondary mb-0">{{ $course ? 'Belum ada tugas untuk kursus ini.' : 'Belum ada tugas pada kursus yang Anda ikuti.' }}</p>
                @unless($course)
                    <a class="btn btn-success mt-3 align-self-center" href="{{ route('courses.index') }}">Jelajahi kursus</a>
                @endunless
            </div>
        @endforelse
    </div>
</x-app-layout>
