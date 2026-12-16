# Publikasi demo CodeAcademy Indonesia

## GitHub Pages — demo statis yang aktif

Demo siswa publik: <https://rajivndela.github.io/codeacademy-indonesia-demo/>

GitHub Pages menyajikan halaman statis dari root branch `main`; tidak menjalankan Laravel/PHP dan tidak memerlukan database, akun, password, atau kartu pembayaran. Konten kursus ada dalam `static-demo-content.json`; editor Monaco dan worker lokalnya dibangun ke `static-demo-assets/`. File `.nojekyll` di root memastikan seluruh chunk Monaco, termasuk file yang diawali garis bawah, ikut diterbitkan.

Yang dapat dicoba:

- 20 kursus gratis, 116 pelajaran, 116 latihan, 94 kuis (1.056 soal), 20 tugas, dan 20 proyek akhir.
- Pencarian katalog, materi pelajaran, latihan kode awal, serta penyimpanan progres dan hasil kuis di browser.
- Editor Monaco untuk HTML, CSS, JavaScript, PHP, Python, TypeScript, SQL, Bash, dan Dart.
- Pratinjau HTML/CSS di iframe terisolasi. Hasil lama dikosongkan saat kode diedit; pratinjau tidak ditampilkan untuk HTML/CSS kosong atau yang gagal pemeriksaan. JavaScript berjalan di Web Worker terpisah dengan batas waktu 2,5 detik. PHP, Python, TypeScript, SQL, Bash, dan Dart hanya editor.

Batasan:

- Ini simulasi statis untuk satu profil siswa, bukan akun yang terautentikasi.
- Progres hanya disimpan di penyimpanan lokal browser dan tidak tersinkron ke perangkat lain.
- Pendaftaran, backend Laravel, database, transaksi, email, serta sertifikat resmi tidak tersedia.
- Pengumpulan tugas/proyek tidak tersedia. Progres dan nilai kuis tidak disinkronkan ke server.
- Siapa pun yang memiliki URL dapat membuka demo publik. Jangan memasukkan informasi pribadi.

Perbarui snapshot konten dari database Laravel yang berisi kursus terbit dan gratis dengan `npm run export:pages-content`, kemudian bangun bundle Monaco dengan `npm run build:pages`. Hasil ekspor tidak memuat akun atau data siswa. Commit `.nojekyll`, folder `static-demo-assets/`, halaman, dan JSON konten untuk deployment GitHub Pages.

Jalankan pengujian halaman statis secara lokal dengan:

```powershell
npm run test:pages
```

## Aplikasi Laravel

Konfigurasi Render pada `render.yaml` disediakan sebagai opsi terpisah untuk menjalankan aplikasi Laravel penuh; opsi ini tidak dipakai oleh GitHub Pages dan belum dideploy. Hosting Laravel membutuhkan layanan yang menjalankan PHP dan database. Jika layanan meminta metode pembayaran, jangan lanjutkan tanpa persetujuan Anda.
