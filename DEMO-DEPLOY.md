# Publikasi demo CodeAcademy Indonesia

## GitHub Pages — demo statis yang aktif

Demo siswa publik: <https://rajivndela.github.io/codeacademy-indonesia-demo/>

GitHub Pages menyajikan `index.html`, `static-demo.css`, dan `static-demo.js` dari root branch `main`. Halaman ini tidak menjalankan Laravel/PHP dan tidak memerlukan database, akun, password, atau kartu pembayaran.

Yang dapat dicoba:

- Dashboard siswa demo, katalog, materi, dan progres belajar.
- Pencarian kursus serta penandaan materi selesai.
- Pratinjau HTML di iframe terisolasi; JavaScript, form, dan permintaan jaringan dari kode pratinjau diblokir.

Batasan:

- Ini simulasi statis untuk satu profil siswa, bukan akun yang terautentikasi.
- Progres hanya disimpan di penyimpanan lokal browser dan tidak tersinkron ke perangkat lain.
- Pendaftaran, backend Laravel, database, transaksi, email, serta sertifikat resmi tidak tersedia.
- Siapa pun yang memiliki URL dapat membuka demo publik. Jangan memasukkan informasi pribadi.

Jalankan pengujian halaman statis secara lokal dengan:

```powershell
npm run test:pages
```

## Aplikasi Laravel

Konfigurasi Render pada `render.yaml` disediakan sebagai opsi terpisah untuk menjalankan aplikasi Laravel penuh; opsi ini tidak dipakai oleh GitHub Pages dan belum dideploy. Hosting Laravel membutuhkan layanan yang menjalankan PHP dan database. Jika layanan meminta metode pembayaran, jangan lanjutkan tanpa persetujuan Anda.
