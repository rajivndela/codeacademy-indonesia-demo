<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Sertifikat — CodeAcademy Indonesia</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
<main class="container py-5">
    <div class="card border-success text-white text-center mx-auto p-5" style="background:#101713;max-width:700px">
        <i class="bi bi-shield-check text-success display-4"></i>
        <h2 class="mt-3">Sertifikat Terverifikasi</h2>
        <p class="text-secondary">Nomor {{ $certificate->certificate_number }}</p>
        <hr class="border-secondary">
        <p class="text-secondary mb-1">Nama siswa</p>
        <h4>{{ $certificate->user->name }}</h4>
        <p class="text-secondary mb-1 mt-3">Kursus</p>
        <h5 class="text-success">{{ $certificate->course->title }}</h5>
        <p class="text-secondary mt-3">Instruktur: {{ $certificate->course->instructor?->name }}</p>
        <p class="text-secondary">Diterbitkan: {{ $certificate->issued_at->format('d M Y') }}</p>
    </div>
</main>
</body>
</html>
