<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <p class="small text-success fw-semibold text-uppercase mb-1">Proyek akhir</p>
                <h2 class="h4 mb-0 text-white">{{ $course->title }}</h2>
            </div>
            <a href="{{ route('instructor.courses.index') }}" class="btn btn-outline-light">Kembali ke kursus</a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <section class="card border-secondary text-white mb-4" style="background:#101713">
            <div class="card-body p-4">
                <h3 class="h5">Buat proyek akhir</h3>
                <p class="small text-secondary">Tulis tujuan, persyaratan, langkah kerja, tools, bahan awal, serta rubrik. Simpan sebagai draft untuk ditinjau sebelum diterbitkan.</p>
                <form method="POST" action="{{ route($routePrefix.'.store', $course) }}">
                    @csrf
                    @include('instructor.projects.fields', ['project' => null, 'idPrefix' => 'new-project'])
                    <button class="btn btn-success mt-3" type="submit">Simpan proyek</button>
                </form>
            </div>
        </section>

        <div class="d-flex justify-content-between align-items-end mb-3">
            <div>
                <p class="section-eyebrow mb-1">Pengelolaan proyek</p>
                <h3 class="h5 text-white mb-0">Proyek pada kursus ini</h3>
            </div>
            <span class="small text-secondary">{{ $projects->count() }} proyek</span>
        </div>

        <div class="row g-3">
            @forelse($projects as $project)
                <div class="col-12">
                    <article class="card border-secondary text-white" style="background:#101713">
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                                <div>
                                    <span class="badge {{ $project->status === 'published' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $project->status === 'published' ? 'Terbit' : 'Draft' }}
                                    </span>
                                    <h4 class="h5 mt-2 mb-1">{{ $project->title }}</h4>
                                    <p class="text-secondary mb-1">{{ $project->objective }}</p>
                                    <small class="text-secondary">{{ $project->submissions_count }} pengumpulan · Maks. {{ $project->max_score }} poin</small>
                                </div>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-sm btn-outline-success"
                                       href="{{ route($routePrefix.'.submissions', [$course, $project]) }}">Lihat pengumpulan</a>
                                    <form method="POST" action="{{ route($routePrefix.'.destroy', [$course, $project]) }}"
                                          onsubmit="return confirm('Arsipkan proyek ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Arsipkan</button>
                                    </form>
                                </div>
                            </div>

                            <details class="mt-3">
                                <summary class="text-success">Ubah rincian proyek</summary>
                                <form method="POST" action="{{ route($routePrefix.'.update', [$course, $project]) }}" class="mt-3">
                                    @csrf
                                    @method('PUT')
                                    @include('instructor.projects.fields', [
                                        'project' => $project,
                                        'idPrefix' => 'project-'.$project->id,
                                    ])
                                    <button class="btn btn-success mt-3" type="submit">Simpan perubahan</button>
                                </form>
                            </details>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state text-secondary">Belum ada proyek akhir untuk kursus ini.</div>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
