<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">Sertifikat Saya</h2></x-slot>
    <div class="container py-4">
        @if($certificates->count())
            <div class="row g-3">
                @foreach($certificates as $certificate)
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-secondary text-white h-100" style="background:#101713">
                            <div class="card-body">
                                <span class="badge bg-success mb-3">Terverifikasi</span>
                                <h5>{{ $certificate->course->title }}</h5>
                                <small class="text-secondary">{{ $certificate->certificate_number }}</small>
                                <p class="text-secondary mt-2 mb-3">Diterbitkan {{ $certificate->issued_at->format('d M Y') }}</p>
                                <a class="btn btn-outline-light btn-sm" href="{{ route('student.certificates.show',$certificate) }}">Lihat</a>
                                <a class="btn btn-success btn-sm" href="{{ route('student.certificates.download',$certificate) }}">Download PDF</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-3">{{ $certificates->links() }}</div>
        @else
            <div class="card border-secondary text-center py-5" style="background:#101713">
                <i class="bi bi-award fs-1 text-secondary"></i>
                <p class="text-secondary mt-3">Belum ada sertifikat. Selesaikan semua materi dan ujian kursus untuk menerbitkan sertifikat.</p>
            </div>
        @endif
    </div>
</x-app-layout>
