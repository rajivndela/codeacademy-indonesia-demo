<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">Sertifikat</h2></x-slot>
    <div class="container py-4">
        <div class="card border-success text-white text-center mx-auto p-4" style="background:#101713;max-width:800px">
            <span class="text-success fw-bold">&lt;/&gt; CODEACADEMY INDONESIA</span>
            <h1 class="mt-4">SERTIFIKAT KELULUSAN</h1>
            <p class="text-secondary mt-4 mb-1">Diberikan kepada</p>
            <h3>{{ $certificate->user->name }}</h3>
            <p class="text-secondary mt-3">Atas penyelesaian kursus</p>
            <h4 class="text-success">{{ $certificate->course->title }}</h4>
            <p class="mt-4">Instruktur: {{ $certificate->course->instructor?->name }}</p>
            <p class="text-secondary">Nomor: {{ $certificate->certificate_number }}</p>
            <p class="text-secondary">Tanggal: {{ $certificate->issued_at->format('d M Y') }}</p>
            <div class="d-flex justify-content-center gap-2 mt-3">
                <a class="btn btn-success" href="{{ route('student.certificates.download',$certificate) }}">Download PDF</a>
                <a class="btn btn-outline-light" href="{{ route('certificates.verify',$certificate) }}" target="_blank">Verifikasi Publik</a>
            </div>
        </div>
    </div>
</x-app-layout>
