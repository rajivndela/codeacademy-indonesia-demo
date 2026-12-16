# CodeAcademy Indonesia

Platform LMS pembelajaran pemrograman berbasis Laravel 12.

## Demo Statis Publik

Demo siswa statis tersedia di [GitHub Pages](https://rajivndela.github.io/codeacademy-indonesia-demo/). Klik **Buka demo siswa** untuk mencoba dashboard, katalog 20 kursus gratis, 116 pelajaran, 116 latihan, 94 kuis dengan 1.056 soal, 20 tugas, dan 20 proyek akhir. Editor Monaco menyediakan sintaks untuk HTML, CSS, JavaScript, PHP, Python, TypeScript, SQL, Bash, dan Dart. HTML/CSS dipratinjau dalam iframe terisolasi, JavaScript dijalankan di Web Worker dengan batas waktu, dan bahasa lain hanya tersedia sebagai editor. Pratinjau lama dikosongkan saat kode diubah; kode HTML/CSS kosong atau tidak lolos pemeriksaan tidak menghasilkan pratinjau.

Halaman ini hanya simulasi frontend: tidak menjalankan Laravel atau memakai database. Progres tersimpan di browser yang sedang digunakan; login sungguhan, pembayaran, pengumpulan tugas/proyek, sertifikat resmi, dan sinkronisasi antarperangkat tidak tersedia.

Konten publik diekspor dari kursus Laravel yang berstatus terbit dan gratis. Untuk memperbarui snapshot setelah kurikulum siap, jalankan `npm run export:pages-content`, lalu `npm run build:pages`. Build menghasilkan JavaScript dan CSS Monaco di `static-demo-assets/`; sertakan folder itu bersama `index.html`, `static-demo.css`, `.nojekyll`, dan `static-demo-content.json` saat menerbitkan GitHub Pages. `.nojekyll` diperlukan agar Pages tidak mengabaikan chunk Monaco yang namanya diawali garis bawah. Ekspor hanya menyertakan konten kursus publik, bukan akun atau data siswa.

## Persyaratan

- Windows 10/11
- XAMPP dengan PHP 8.2+, Apache, dan MySQL
- Composer 2
- Node.js 20+ dan npm

## Instalasi Lokal

1. Aktifkan Apache dan MySQL di XAMPP.
2. Masuk ke folder proyek:

```powershell
cd C:\xampp\htdocs\codeacademy-indonesia
```

3. Buat database:

```sql
CREATE DATABASE codeacademy_indonesia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

4. Sesuaikan `.env`:

```dotenv
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=codeacademy_indonesia
DB_USERNAME=root
DB_PASSWORD=
```

5. Instal dan siapkan aplikasi:

```powershell
composer install
npm install
php artisan storage:link
php artisan migrate
php artisan db:seed
npm run build
```

`php artisan db:seed` menyiapkan 20 kategori kurikulum, enam kurikulum inti, proyek akhir dari tugas kurikulum yang sudah ada, dan data demo. Seeder kurikulum idempoten. Seeder kategori dapat dijalankan sendiri tanpa menghapus data:

```powershell
php artisan db:seed --class=CurriculumCategoriesSeeder
```

Untuk menambahkan kurikulum lengkap, jalankan seeder berikut. Jika akun instruktur belum ada, Artisan akan meminta email, nama, dan password secara interaktif (input password tidak ditampilkan). Seeder tidak membuat akun demo dan tidak mengubah akun yang sudah ada:

```powershell
php artisan db:seed --class=FullCurriculaSeeder
```

Seeder kurikulum lengkap bersifat idempoten dan menyiapkan jalur pemula, menengah, dan lanjut untuk 20 kategori. Enam kategori inti mempertahankan materi pemula yang sudah tersedia; kategori lain memperoleh materi pada ketiga level. Jalur Python pemula dan Bootstrap 5 pemula masing-masing diperluas menjadi 10 bab; tujuh bab tambahan pada tiap jalur memiliki teori, contoh kode, penjelasan, latihan beserta solusi, kuis, tugas mandiri, ringkasan, dan referensi dokumentasi resmi. Jalur tambahan lainnya berisi materi per bab, editor latihan yang sesuai dengan bahasa, kuis pemahaman, dan proyek akhir. Latihan bahasa yang didukung runner browser atau PHP/Python dapat dijalankan langsung; latihan bahasa lain tetap dapat dikerjakan dan dikirim untuk ditinjau instruktur. Video hanya muncul setelah instruktur mengunggah berkas yang tersedia, tanpa URL contoh.

Di katalog publik, kursus level pemula gratis; level menengah dan lanjut ditandai sebagai Premium dan aksesnya termasuk dalam paket langganan bulanan atau tahunan. Semua 60 kursus tersedia pada katalog setelah seeder dijalankan. Payment gateway belum dikonfigurasi, sehingga transaksi Premium tetap `pending` dan belum memberi akses sampai pembayaran terverifikasi.

Seeder lengkap juga menambahkan paket Free, Premium Bulanan, Premium Tahunan, pengaturan awal yang tidak menimpa konfigurasi admin, dan satu artikel panduan dalam status **draft**. Artikel tidak muncul di halaman publik sampai ditinjau dan diterbitkan oleh admin. Untuk hanya mengisi katalog tanpa menjalankan ulang kurikulum:

```powershell
php artisan db:seed --class=PlatformCatalogSeeder
```

`FullCurriculaSeeder` juga menyiapkan ujian akhir untuk semua 20 kategori. Enam kategori inti mempertahankan bank soal yang sudah ada; 14 kategori non-inti menerima bank soal baru berisi 20 soal pilihan ganda per ujian. Seeder hanya menambah pertanyaan yang belum ada dan dapat dijalankan kembali tanpa membuat duplikat.

Untuk memindahkan tugas kurikulum berjudul “Proyek Akhir” yang sudah ada ke fitur proyek baru tanpa membuat duplikat atau menimpa suntingan, jalankan:

```powershell
php artisan db:seed --class=CurriculumProjectsSeeder
```

Seeder katalog memerlukan akun administrator yang sudah ada dan tidak membuat atau mengubah akun pengguna.

6. Jalankan server:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

## Akun Demo Pengembangan Lokal

| Role | Email | Password |
|---|---|---|
| Administrator | admin@codeacademy.test | password |
| Instruktur | instruktur@codeacademy.test | password |
| Siswa | siswa@codeacademy.test | password |

Kredensial ini hanya untuk pengembangan lokal dan tidak digunakan oleh demo GitHub Pages. Ubah atau hapus akun demo sebelum deployment produksi.

## Navigasi dan Riwayat Transaksi

Navigasi pengguna menampilkan menu sesuai peran dan tetap terbuka pada layout utama agar dapat langsung digunakan. Administrator mengakses dashboard, kursus, pengguna, transaksi, serta menu pengelolaan. Instruktur membuka daftar kursus untuk mengelola modul, pelajaran/video, latihan, kuis/ujian, tugas, proyek akhir, dan progres siswa. Siswa memiliki katalog, editor, tugas, proyek, premium, sertifikat, notifikasi, serta menu riwayat transaksi.

Riwayat transaksi siswa tersedia di `/siswa/transaksi` dan hanya menampilkan transaksi akun yang sedang masuk. Menu ini membaca tabel transaksi yang sudah ada, sehingga tidak memerlukan migrasi tambahan.

Dashboard siswa menandai kursus Premium tanpa langganan aktif sebagai terkunci dan mengarahkan ke halaman paket; kartu tersebut tidak dihitung sebagai kursus yang sedang dapat dipelajari. Membuka pelajaran Premium secara langsung juga diarahkan ke halaman paket dengan keterangan yang jelas.

## Proyek Akhir

Instruktur mengelola materi, video, latihan, kuis/ujian, tugas, dan proyek dari halaman kursus miliknya. Administrator dapat mengelola modul, pelajaran/video, latihan, kuis/ujian, tugas, dan proyek pada kursus mana pun dari daftar kursus. Pemilik kursus tetap menjadi satu-satunya instruktur yang dapat mengelola kontennya. Pengumpulan proyek mendukung nilai dan umpan balik; lampiran dibatasi 10 MB dan disimpan pada disk privat. Proyek baru tersedia setelah migrasi:

```powershell
php artisan migrate
```

Jalankan migrasi biasa setelah memastikan konfigurasi database dan backup tersedia. Jangan gunakan `migrate:fresh` pada database yang berisi data.

## Halaman Publik dan Kontak

Tentang Kami, Kategori, Harga, FAQ, Kontak, Kebijakan Privasi, dan Syarat & Ketentuan tersedia pada navigasi publik dan sitemap. Tombol kontak membuka WhatsApp pada `https://wa.me/6282314178912`; nomor tampilan dan URL dapat dikonfigurasi melalui `SITE_PHONE` dan `SITE_WHATSAPP_URL`. Instagram dan Facebook dapat diatur melalui `SITE_INSTAGRAM` dan `SITE_FACEBOOK`. Kebijakan Privasi dan Syarat & Ketentuan yang tersedia adalah draf produk dan perlu ditinjau penasihat hukum sebelum dipakai sebagai dokumen legal.

## Verifikasi Email

Email wajib diverifikasi sebelum pengguna dapat membuka dashboard, halaman admin, instruktur, atau siswa. Pendaftaran, pembuatan akun oleh admin, dan perubahan alamat email mengirimkan tautan verifikasi; mengganti email membatalkan verifikasi sebelumnya.

Mailer aktif pada lingkungan lokal saat ini adalah `log`. Dalam mode ini, Laravel **tidak mengirim email ke inbox**; tautan hanya dicatat di `storage/logs/laravel.log`. Halaman verifikasi kini menampilkan peringatan ini, bukan mengklaim bahwa email sudah sampai.

Tautan verifikasi adalah tautan bertanda tangan dan berlaku terbatas. Buka tautan terbaru di browser yang sama saat Anda masuk ke akun yang alamat emailnya sedang diverifikasi. Untuk server lokal yang dijalankan pada `http://127.0.0.1:8000`, pastikan `APP_URL` di `.env` juga persis `http://127.0.0.1:8000`; setelah mengubahnya, jalankan `php artisan config:clear`, mulai ulang server, lalu kirim ulang tautan. Halaman verifikasi menampilkan email akun yang sedang masuk agar ketidakcocokan akun lebih mudah diketahui.

Untuk mengirim email sungguhan, isi konfigurasi SMTP milik Anda di `.env` (contoh Gmail memerlukan App Password, bukan password akun biasa):

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=alamat-pengirim@gmail.com
MAIL_PASSWORD=app-password-smtp
MAIL_FROM_ADDRESS=alamat-pengirim@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

Jangan masukkan kredensial nyata ke source control atau kirimkan melalui chat. Setelah mengubah `.env`, jalankan `php artisan config:clear`, restart `php artisan serve`/Apache, masuk kembali ke `/verify-email`, lalu klik **Kirim ulang email verifikasi**. Periksa juga folder spam dan pastikan provider mengizinkan SMTP.

## Pemeriksaan Sebelum Produksi

- Atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` HTTPS, dan `APP_KEY` yang aman melalui konfigurasi environment hosting.
- Konfigurasikan SMTP dan lakukan uji pengiriman/verifikasi email.
- Hubungkan payment gateway resmi dan webhook terverifikasi sebelum mengiklankan checkout. Paket premium tersedia, tetapi checkout tetap `pending` sampai integrasi resmi diaktifkan.
- Ganti/hapus akun demo, siapkan backup database, dan jalankan runner kode hanya dengan isolasi yang sudah diuji.

## Pengujian

```powershell
php artisan test
npm run build
```

## Status Pembayaran

Checkout saat ini membuat transaksi dan langganan berstatus `pending`. Status `paid` dan aktivasi Premium harus berasal dari webhook atau verifikasi payment gateway resmi.

## Eksekusi PHP dan Python

Eksekusi PHP/Python tidak dijalankan oleh web server. Produksi memerlukan runner terisolasi dengan batas waktu, memori, CPU, dan jaringan.

### Aktifkan runner lokal

1. Instal dan jalankan Docker Desktop.
2. Jalankan PowerShell:

```powershell
cd C:\xampp\htdocs\codeacademy-indonesia
powershell -ExecutionPolicy Bypass -File .\scripts\setup-code-runner.ps1
```

3. Pastikan output menampilkan `PHP runner OK` dan `Python runner OK`.

Endpoint Laravel memakai container `php:8.3-cli` dan `python:3.12-slim` dengan:

- network disabled
- memory limit 128 MB
- filesystem root read-only dan direktori sementara terbatas 16 MB
- CPU limit 0.5
- process limit 32
- proses non-root, tanpa Linux capabilities, dan output dibatasi 20 KB per stream
- timeout eksekusi 5 detik

Editor menampilkan satu bahasa dan satu editor Monaco pada satu waktu. HTML/CSS/JavaScript berjalan di iframe `sandbox` tanpa akses same-origin, dengan CSP yang memblokir koneksi jaringan. PHP/Python hanya dapat dijalankan melalui Docker; jika runner tidak aktif, editor menampilkan status tidak tersedia dan tidak membuat output palsu.

### Kuota clue editor

Clue diberikan bertahap berdasarkan diagnostik Monaco atau pesan error dari runner. Tiga clue tersedia untuk satu kondisi kode/error; mengubah kode atau pesan diagnostik memulai konteks clue baru. Kuota dihitung per bulan kalender dan disimpan per pengguna:

- Paket gratis: 3 clue per bulan.
- Premium bulanan: 50 clue per bulan.
- Premium tahunan aktif: tanpa batas.

Migrasi menambah tabel `code_clue_usages`; setelah membuat backup database, jalankan `php artisan migrate` untuk menerapkannya. Jangan gunakan `migrate:fresh` pada database yang berisi data.

## Webhook Pembayaran

Tambahkan secret HMAC ke `.env`:

```dotenv
PAYMENT_WEBHOOK_SECRET=rahasia-panjang-acak
```

Kirim POST ke `/webhooks/payment` dengan header `X-Webhook-Signature` berisi `HMAC-SHA256` dari raw body menggunakan secret tersebut. Payload wajib memuat `transaction_id`, `status`, dan `provider_reference`.
