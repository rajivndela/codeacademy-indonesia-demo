<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 28px; }
        body { font-family: DejaVu Sans, sans-serif; color: #101713; border: 10px solid #39FF14; padding: 46px; height: 650px; box-sizing: border-box; }
        .brand { color: #087f5b; font-size: 16px; font-weight: bold; }
        .center { text-align: center; }
        h1 { font-size: 34px; margin: 70px 0 20px; }
        .name { color: #087f5b; font-size: 30px; margin: 12px 0; }
        .course { font-size: 22px; margin: 12px 0; }
        .meta { margin-top: 40px; font-size: 12px; color: #555; }
        .qr { position: absolute; right: 60px; bottom: 55px; width: 120px; }
    </style>
</head>
<body>
    <div class="brand">CODEACADEMY INDONESIA</div>
    <div class="center">
        <h1>SERTIFIKAT KELULUSAN</h1>
        <p>Diberikan kepada</p>
        <div class="name">{{ $student->name }}</div>
        <p>atas penyelesaian kursus</p>
        <div class="course">{{ $course->title }}</div>
    </div>
    <div class="meta">
        Instruktur: {{ $course->instructor?->name }}<br>
        Tanggal penyelesaian: {{ $certificate->issued_at->format('d M Y') }}<br>
        Nomor sertifikat: {{ $certificate->certificate_number }}
    </div>
    <img class="qr" src="{{ $qrDataUri }}" alt="QR Verifikasi">
</body>
</html>
