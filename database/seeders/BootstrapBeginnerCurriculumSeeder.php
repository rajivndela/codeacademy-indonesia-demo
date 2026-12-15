<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;
use RuntimeException;

class BootstrapBeginnerCurriculumSeeder extends Seeder
{
    /**
     * @var array<int, array{title: string, objective: string, content: string, starter: string, solution: string, hint: string, question: string, answer: string, distractors: array<int, string>, explanation: string}>
     */
    private const LESSONS = [
        [
            'title' => 'Utility classes untuk jarak, warna, dan teks',
            'objective' => 'Memakai utility Bootstrap untuk mengatur spacing, warna, dan tipografi dengan konsisten.',
            'content' => <<<'MARKDOWN'
## Pengantar dan tujuan belajar
Utility classes adalah kelas CSS siap pakai untuk kebutuhan kecil yang sering berulang. Setelah bab ini, Anda dapat mengatur jarak, warna, dan tipografi dengan skala Bootstrap sebelum menulis CSS khusus.

## Teori dan subbab
- Spacing seperti `p-3`, `mt-2`, dan `gap-3` memakai skala jarak yang konsisten.
- Utility warna memiliki nama peran, misalnya `text-success` dan `bg-light`; jangan mengandalkannya sebagai satu-satunya penanda makna.
- `fw-bold`, `text-center`, dan `lead` mengubah bobot, alignment, serta penekanan teks.
- Kelas responsif seperti `text-md-start` aktif mulai breakpoint yang disebutkan.

## Contoh yang dapat dijalankan
```html
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<main class="container py-4">
  <section class="p-3 mb-3 bg-light rounded">
    <p class="text-success fw-bold mb-1">Status: aktif</p>
    <h1 class="h3 mb-2">Ringkasan belajar</h1>
    <p class="text-secondary mb-0">Progres diperbarui hari ini.</p>
  </section>
</main>
```

`container` membatasi lebar konten, `py-4` memberi padding vertikal, sedangkan `mb-*` mengatur jarak bawah. Kombinasi ini konsisten tanpa selector CSS baru.

## Latihan dan pembahasan
Tambahkan ruang dalam kartu dengan `p-3` dan jarak antar elemen dengan kelas `mb-*`. Warna teks status sebaiknya tetap memiliki label yang menjelaskan status.

## Tugas mandiri
Buat panel informasi profil dengan judul, deskripsi, dan status. Uji pada layar sempit dan lebar.

## Ringkasan dan referensi
Pilih utility untuk aturan sederhana yang terpakai lokal; pindahkan pola berulang yang kompleks ke komponen atau CSS terorganisasi. Referensi: [Bootstrap Spacing](https://getbootstrap.com/docs/5.3/utilities/spacing/) dan [Colors](https://getbootstrap.com/docs/5.3/utilities/colors/).
MARKDOWN,
            'starter' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<main class="container py-4">
  <section class="bg-light rounded">
    <h1>Ringkasan belajar</h1>
    <p>Progres diperbarui hari ini.</p>
  </section>
</main>
HTML,
            'solution' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<main class="container py-4">
  <section class="p-3 mb-3 bg-light rounded">
    <p class="text-success fw-bold mb-1">Status: aktif</p>
    <h1 class="h3 mb-2">Ringkasan belajar</h1>
    <p class="text-secondary mb-0">Progres diperbarui hari ini.</p>
  </section>
</main>
HTML,
            'hint' => 'Coba p-3, mb-3, text-success, dan text-secondary untuk kebutuhan yang berbeda.',
            'question' => 'Kelas Bootstrap mana yang memberi padding di semua sisi dengan ukuran skala 3?',
            'answer' => 'p-3',
            'distractors' => ['m-3', 'gap-3', 'px-auto'],
            'explanation' => '`p-3` memberi padding di semua sisi. `m-3` mengatur margin, bukan padding.',
        ],
        [
            'title' => 'Buttons, alerts, badges, dan cards',
            'objective' => 'Memilih komponen Bootstrap yang sesuai untuk aksi, pesan status, label, dan konten ringkas.',
            'content' => <<<'MARKDOWN'
## Pengantar dan tujuan belajar
Komponen Bootstrap memberi pola visual yang konsisten. Bab ini membedakan tombol aksi, alert untuk pesan, badge untuk label singkat, dan card untuk mengelompokkan konten.

## Teori dan subbab
- `btn` perlu dipasangkan dengan variant seperti `btn-primary` atau `btn-outline-secondary`.
- Gunakan elemen `<button>` untuk aksi dan `<a>` untuk navigasi.
- Alert memuat pesan yang relevan; warna tidak boleh menggantikan teks penjelas.
- Card mengelompokkan judul, isi, serta aksi yang berhubungan.

## Contoh yang dapat dijalankan
```html
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<article class="card" style="max-width: 24rem">
  <div class="card-body">
    <h2 class="h5 card-title">Kursus HTML <span class="badge text-bg-success">Aktif</span></h2>
    <p class="card-text">Lanjutkan bab berikutnya untuk memperbarui progres.</p>
    <div class="alert alert-info" role="status">Progres tersimpan.</div>
    <a class="btn btn-primary" href="#materi">Lanjut belajar</a>
  </div>
</article>
```

Card mengelompokkan satu kursus. Badge memberi label singkat, alert menyampaikan status dengan teks, dan link bergaya tombol tetap menjalankan navigasi.

## Latihan dan pembahasan
Tambahkan kartu kursus dengan judul, status, deskripsi, dan link menuju materi. Pastikan variant tombol kontras dan label tetap informatif.

## Tugas mandiri
Buat tiga kartu kursus dengan status berbeda; gunakan alert hanya untuk pesan yang perlu segera diketahui pengguna.

## Ringkasan dan referensi
Pilih komponen berdasarkan fungsi, bukan hanya tampilan. Referensi: [Buttons](https://getbootstrap.com/docs/5.3/components/buttons/), [Alerts](https://getbootstrap.com/docs/5.3/components/alerts/), dan [Cards](https://getbootstrap.com/docs/5.3/components/card/).
MARKDOWN,
            'starter' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<article class="card" style="max-width: 24rem">
  <div class="card-body">
    <h2 class="h5 card-title">Kursus HTML</h2>
    <p class="card-text">Deskripsi kursus.</p>
    <a href="#materi">Lanjut belajar</a>
  </div>
</article>
HTML,
            'solution' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<article class="card" style="max-width: 24rem">
  <div class="card-body">
    <h2 class="h5 card-title">Kursus HTML <span class="badge text-bg-success">Aktif</span></h2>
    <p class="card-text">Lanjutkan bab berikutnya untuk memperbarui progres.</p>
    <div class="alert alert-info" role="status">Progres tersimpan.</div>
    <a class="btn btn-primary" href="#materi">Lanjut belajar</a>
  </div>
</article>
HTML,
            'hint' => 'Gunakan card-body untuk konten, badge untuk status singkat, dan alert untuk pesan.',
            'question' => 'Elemen HTML mana yang paling sesuai untuk aksi yang mengirimkan formulir?',
            'answer' => '<button>',
            'distractors' => ['<span>', '<div>', '<label>'],
            'explanation' => 'Elemen button dengan type submit menjalankan aksi formulir. Gunakan link untuk berpindah ke URL.',
        ],
        [
            'title' => 'Navbar responsif dan collapse',
            'objective' => 'Membangun navigasi yang bisa digunakan di layar lebar maupun ponsel.',
            'content' => <<<'MARKDOWN'
## Pengantar dan tujuan belajar
Navbar menyatukan identitas situs dan tautan navigasi. Pada layar kecil, pola collapse menyembunyikan menu sampai pengguna membuka tombolnya.

## Teori dan subbab
- `navbar-expand-lg` menentukan breakpoint saat menu mulai tampil melebar.
- Tombol collapse harus menunjuk ke ID target melalui `data-bs-target` dan `aria-controls`.
- `aria-expanded` menyatakan keadaan awal tombol; Bootstrap memperbaruinya ketika komponen berubah.
- Bundle JavaScript Bootstrap diperlukan untuk interaksi collapse.

## Contoh yang dapat dijalankan
```html
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="/">CodeAcademy</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#mainMenu" aria-controls="mainMenu"
      aria-expanded="false" aria-label="Buka navigasi">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#kursus">Kursus</a></li>
      </ul>
    </div>
  </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
```

Target `#mainMenu` harus sama dengan ID elemen collapse. `navbar-toggler` memberi kontrol yang dapat dioperasikan dengan keyboard dan dikenali pembaca layar.

## Latihan dan pembahasan
Tambahkan tautan Tentang dan Kontak. Gunakan `aria-label` yang menjelaskan aksi tombol, bukan label umum seperti “klik”.

## Tugas mandiri
Buat navbar untuk katalog kursus, uji pada lebar ponsel, dan pastikan semua tautan dapat dicapai melalui keyboard.

## Ringkasan dan referensi
Collapse adalah komponen JavaScript, bukan hanya kelas CSS. Referensi: [Bootstrap Navbar](https://getbootstrap.com/docs/5.3/components/navbar/) dan [Collapse](https://getbootstrap.com/docs/5.3/components/collapse/).
MARKDOWN,
            'starter' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="/">CodeAcademy</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#mainMenu" aria-controls="mainMenu"
      aria-expanded="false" aria-label="Buka navigasi">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainMenu"></div>
  </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
HTML,
            'solution' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="/">CodeAcademy</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#mainMenu" aria-controls="mainMenu"
      aria-expanded="false" aria-label="Buka navigasi">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#kursus">Kursus</a></li>
      </ul>
    </div>
  </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
HTML,
            'hint' => 'Pastikan nilai data-bs-target identik dengan ID elemen yang memiliki kelas collapse.',
            'question' => 'Untuk apa nilai data-bs-target pada tombol navbar collapse?',
            'answer' => 'Menunjuk elemen collapse yang akan dibuka atau ditutup.',
            'distractors' => ['Menentukan warna navbar.', 'Mengubah URL halaman saat dimuat.', 'Memuat file CSS Bootstrap.'],
            'explanation' => 'Bootstrap menggunakan selector target untuk menghubungkan tombol dengan elemen collapse.',
        ],
        [
            'title' => 'Formulir aksesibel dan validasi native',
            'objective' => 'Menyusun input berlabel dan memakai validasi HTML bersama kelas form Bootstrap.',
            'content' => <<<'MARKDOWN'
## Pengantar dan tujuan belajar
Formulir yang baik menjelaskan data yang diminta dan memberi umpan balik saat input tidak valid. Bootstrap menata kontrol; validasi HTML tetap menjadi dasar fungsionalitas.

## Teori dan subbab
- Hubungkan `<label for>` dengan `id` input agar nama kontrol jelas.
- `form-control` menata input teks, sedangkan `form-select` menata pilihan.
- Atribut seperti `required`, `type="email"`, dan `minlength` memberi validasi dasar di browser.
- Validasi sisi klien meningkatkan UX, tetapi server tetap harus memvalidasi ulang data.

## Contoh yang dapat dijalankan
```html
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<form class="container py-4" action="#" method="get">
  <div class="mb-3">
    <label class="form-label" for="email">Email</label>
    <input class="form-control" id="email" name="email" type="email" required>
    <div class="form-text">Gunakan alamat email aktif.</div>
  </div>
  <button class="btn btn-primary" type="submit">Simpan</button>
</form>
```

Label terikat ke input melalui `for` dan `id`. Browser memeriksa format email dan kewajiban input sebelum mengirimkan formulir.

## Latihan dan pembahasan
Tambahkan input nama yang wajib diisi dan textarea pesan. Setiap kontrol harus memiliki label; placeholder bukan pengganti label.

## Tugas mandiri
Buat formulir pendaftaran kursus dengan email, pilihan level, dan persetujuan syarat. Uji kondisi kosong dan format email salah.

## Ringkasan dan referensi
Bootstrap membantu presentasi, sedangkan HTML menyediakan semantik dan validasi dasar. Referensi: [Bootstrap Forms](https://getbootstrap.com/docs/5.3/forms/overview/) dan [MDN form validation](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Form_validation).
MARKDOWN,
            'starter' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<form class="container py-4" action="#" method="get">
  <div class="mb-3">
    <label for="email">Email</label>
    <input id="email" name="email" type="email">
  </div>
  <button type="submit">Simpan</button>
</form>
HTML,
            'solution' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<form class="container py-4" action="#" method="get">
  <div class="mb-3">
    <label class="form-label" for="email">Email</label>
    <input class="form-control" id="email" name="email" type="email" required>
    <div class="form-text">Gunakan alamat email aktif.</div>
  </div>
  <button class="btn btn-primary" type="submit">Simpan</button>
</form>
HTML,
            'hint' => 'Tambahkan form-label, form-control, dan atribut required pada input.',
            'question' => 'Apa hubungan atribut for pada label dengan elemen input?',
            'answer' => 'Nilai for harus sama dengan id input yang dijelaskan.',
            'distractors' => ['Nilai for harus sama dengan name form.', 'Label harus berada setelah button.', 'Atribut for memuat teks placeholder.'],
            'explanation' => 'Pasangan for/id menghubungkan label dengan kontrol sehingga klik label memfokuskan input dan nama kontrol terbaca oleh teknologi bantu.',
        ],
        [
            'title' => 'Tabel responsif untuk data terstruktur',
            'objective' => 'Menampilkan data tabular dengan heading yang bermakna dan scroll horizontal pada layar sempit.',
            'content' => <<<'MARKDOWN'
## Pengantar dan tujuan belajar
Tabel sesuai untuk data dengan relasi baris-kolom, bukan untuk mengatur layout halaman. Bootstrap menyediakan gaya tabel dan wrapper responsif untuk menjaga isi tetap dapat diakses.

## Teori dan subbab
- Gunakan `<caption>` untuk menjelaskan tujuan tabel.
- Tandai header kolom dengan `<th scope="col">` dan header baris dengan `scope="row"`.
- `table-responsive` menambahkan overflow horizontal ketika ruang tidak cukup.
- Jangan menyembunyikan kolom penting tanpa menyediakan cara alternatif melihat nilainya.

## Contoh yang dapat dijalankan
```html
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<div class="table-responsive">
  <table class="table table-striped">
    <caption>Progres belajar siswa</caption>
    <thead><tr><th scope="col">Nama</th><th scope="col">Progres</th></tr></thead>
    <tbody><tr><th scope="row">Ayu</th><td>80%</td></tr></tbody>
  </table>
</div>
```

Wrapper memungkinkan tabel digeser secara horizontal pada layar sempit. Scope membantu teknologi bantu mengaitkan setiap nilai dengan header yang tepat.

## Latihan dan pembahasan
Tambahkan kolom kursus dan status. Pastikan caption menjelaskan isi tabel dan setiap kolom memiliki header.

## Tugas mandiri
Buat tabel progres tiga siswa dan uji tampilan pada viewport sempit tanpa menghilangkan informasi.

## Ringkasan dan referensi
Tabel menyampaikan data tabular dengan semantik; wrapper responsif menangani overflow. Referensi: [Bootstrap Tables](https://getbootstrap.com/docs/5.3/content/tables/).
MARKDOWN,
            'starter' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<table>
  <tr><td>Ayu</td><td>80%</td></tr>
</table>
HTML,
            'solution' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<div class="table-responsive">
  <table class="table table-striped">
    <caption>Progres belajar siswa</caption>
    <thead><tr><th scope="col">Nama</th><th scope="col">Progres</th></tr></thead>
    <tbody><tr><th scope="row">Ayu</th><td>80%</td></tr></tbody>
  </table>
</div>
HTML,
            'hint' => 'Bungkus tabel dengan table-responsive dan gunakan thead, tbody, serta caption.',
            'question' => 'Apa manfaat wrapper .table-responsive pada tabel Bootstrap?',
            'answer' => 'Menyediakan overflow horizontal saat tabel tidak muat pada layar sempit.',
            'distractors' => ['Mengubah tabel menjadi formulir.', 'Menghapus header tabel.', 'Menambahkan data secara otomatis.'],
            'explanation' => 'Wrapper tersebut menjaga tabel tetap dapat dijelajahi ketika lebar konten melebihi viewport.',
        ],
        [
            'title' => 'Modal dan komponen interaktif',
            'objective' => 'Menghubungkan pemicu modal dengan dialog Bootstrap serta menyiapkan kontrol penutup yang jelas.',
            'content' => <<<'MARKDOWN'
## Pengantar dan tujuan belajar
Modal menampilkan dialog sementara di atas halaman. Modal sesuai untuk tugas singkat yang memerlukan fokus, tetapi tidak sebaiknya dipakai untuk setiap pesan atau alur panjang.

## Teori dan subbab
- Elemen pemicu memakai `data-bs-toggle="modal"` dan selector `data-bs-target`.
- Modal memiliki struktur dialog, content, header, body, serta footer.
- Tombol tutup menggunakan `data-bs-dismiss="modal"` dan harus memiliki nama yang dapat dipahami.
- JavaScript Bootstrap bundle memuat Popper dan plugin modal.

## Contoh yang dapat dijalankan
```html
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmDialog">
  Lihat konfirmasi
</button>
<div class="modal fade" id="confirmDialog" tabindex="-1" aria-labelledby="dialogTitle" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="dialogTitle">Simpan perubahan?</h2>
        <button class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">Periksa perubahan sebelum melanjutkan.</div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
```

Target pada tombol harus sama dengan ID modal. `aria-labelledby` menunjuk judul dialog sehingga konteksnya diumumkan.

## Latihan dan pembahasan
Buat dialog konfirmasi penghapusan dengan tombol batal. Hindari melakukan tindakan destruktif hanya karena dialog dibuka.

## Tugas mandiri
Buat dialog untuk menampilkan ringkasan kursus, uji tombol tutup, Escape, dan interaksi keyboard.

## Ringkasan dan referensi
Gunakan dialog hanya untuk keputusan atau informasi yang memang perlu memusatkan perhatian. Referensi: [Bootstrap Modal](https://getbootstrap.com/docs/5.3/components/modal/).
MARKDOWN,
            'starter' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmDialog">
  Lihat konfirmasi
</button>
<div class="modal fade" id="confirmDialog" tabindex="-1" aria-labelledby="dialogTitle" aria-hidden="true"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
HTML,
            'solution' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmDialog">
  Lihat konfirmasi
</button>
<div class="modal fade" id="confirmDialog" tabindex="-1" aria-labelledby="dialogTitle" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header">
      <h2 class="modal-title fs-5" id="dialogTitle">Simpan perubahan?</h2>
      <button class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
    </div>
    <div class="modal-body">Periksa perubahan sebelum melanjutkan.</div>
  </div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
HTML,
            'hint' => 'Isi modal dengan modal-dialog dan modal-content; hubungkan judul melalui aria-labelledby.',
            'question' => 'Atribut apa yang menghubungkan tombol pemicu dengan modal yang akan dibuka?',
            'answer' => 'data-bs-target',
            'distractors' => ['aria-expanded', 'data-bs-dismiss', 'href saja'],
            'explanation' => 'data-bs-target berisi selector elemen modal yang dikendalikan oleh tombol.',
        ],
        [
            'title' => 'Menyusun dashboard admin sederhana',
            'objective' => 'Menggabungkan grid responsif dan komponen Bootstrap menjadi halaman dashboard yang terstruktur.',
            'content' => <<<'MARKDOWN'
## Pengantar dan tujuan belajar
Bab terakhir menggabungkan layout, komponen, dan utility menjadi dashboard ringkas. Tujuannya adalah memilih struktur yang mudah dipindai dan tetap berfungsi pada ukuran layar berbeda.

## Teori dan subbab
- Gunakan container dan row/col untuk layout; jangan memakai grid untuk data tabular.
- Kartu ringkasan sebaiknya memiliki label, nilai, dan konteks waktu.
- Susun urutan heading secara logis dan gunakan landmark seperti `<main>`.
- Uji breakpoint, navigasi keyboard, kontras, dan tampilan saat konten bertambah.

## Contoh yang dapat dijalankan
```html
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<main class="container py-4">
  <h1 class="h2 mb-4">Dashboard kursus</h1>
  <div class="row g-3">
    <section class="col-12 col-md-6 col-xl-4">
      <article class="card h-100"><div class="card-body">
        <h2 class="h6 text-secondary">Siswa aktif</h2><p class="display-6 mb-0">128</p>
      </div></article>
    </section>
    <section class="col-12 col-md-6 col-xl-4">
      <article class="card h-100"><div class="card-body">
        <h2 class="h6 text-secondary">Kursus tersedia</h2><p class="display-6 mb-0">12</p>
      </div></article>
    </section>
  </div>
</main>
```

`col-12` menumpuk kartu pada ponsel, lalu `col-md-6` dan `col-xl-4` mengubah jumlah kolom pada breakpoint. `g-3` memberi jarak konsisten.

## Latihan dan pembahasan
Tambahkan kartu progres dan bagian aktivitas terbaru. Gunakan heading yang berurutan serta teks yang menjelaskan angka.

## Tugas proyek
Buat dashboard admin responsif berisi navigasi, tiga kartu statistik, tabel kursus, dan satu pesan status. Kriteria: layout beradaptasi, markup semantik, label jelas, dan tidak ada overflow horizontal yang tidak disengaja.

## Ringkasan dan referensi
Gabungkan komponen berdasarkan makna dan validasi layout pada ukuran layar nyata. Referensi: [Bootstrap Grid](https://getbootstrap.com/docs/5.3/layout/grid/) dan [Bootstrap Components](https://getbootstrap.com/docs/5.3/components/).
MARKDOWN,
            'starter' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<main class="container py-4">
  <h1>Dashboard kursus</h1>
  <div class="row">
    <!-- Tambahkan kartu statistik responsif. -->
  </div>
</main>
HTML,
            'solution' => <<<'HTML'
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<main class="container py-4">
  <h1 class="h2 mb-4">Dashboard kursus</h1>
  <div class="row g-3">
    <section class="col-12 col-md-6 col-xl-4">
      <article class="card h-100"><div class="card-body">
        <h2 class="h6 text-secondary">Siswa aktif</h2><p class="display-6 mb-0">128</p>
      </div></article>
    </section>
    <section class="col-12 col-md-6 col-xl-4">
      <article class="card h-100"><div class="card-body">
        <h2 class="h6 text-secondary">Kursus tersedia</h2><p class="display-6 mb-0">12</p>
      </div></article>
    </section>
  </div>
</main>
HTML,
            'hint' => 'Gunakan col-12 sebagai ukuran dasar, lalu col-md-6 atau col-xl-4 untuk layar yang lebih luas.',
            'question' => 'Apa fungsi kelas g-3 pada Bootstrap grid?',
            'answer' => 'Memberi gutter atau jarak antar item grid.',
            'distractors' => ['Mengatur jumlah maksimal baris.', 'Membuat teks menjadi tebal.', 'Mengaktifkan modal Bootstrap.'],
            'explanation' => 'Kelas g-* mengatur gutter horizontal dan vertikal pada row atau grid.',
        ],
    ];

    public function run(): void
    {
        $category = Category::query()->where('slug', 'bootstrap-5')->first();
        $course = $category
            ? Course::query()->where('category_id', $category->id)->where('slug', 'bootstrap-5-pemula')->first()
            : null;

        if (! $course) {
            throw new RuntimeException('Kursus Bootstrap 5 pemula belum tersedia. Jalankan ExpandedCurriculaSeeder terlebih dahulu.');
        }

        $order = 4;
        foreach (self::LESSONS as $item) {
            $moduleTitle = sprintf('Bab %02d - %s', $order, $item['title']);
            $module = Module::query()->firstOrCreate(
                ['course_id' => $course->id, 'title' => $moduleTitle],
                [
                    'description' => $item['objective'],
                    'sort_order' => $order,
                ],
            );
            $lesson = Lesson::query()->firstOrCreate(
                ['slug' => $course->slug.'-bab-'.$order],
                [
                    'course_module_id' => $module->id,
                    'title' => $item['title'],
                    'content' => $item['content'],
                    'duration_minutes' => 40,
                    'sort_order' => 1,
                    'is_free' => true,
                ],
            );

            Exercise::query()->firstOrCreate(
                ['lesson_id' => $lesson->id, 'title' => 'Praktik: '.$item['title']],
                [
                    'created_by' => $course->instructor_id,
                    'description' => $item['objective'],
                    'instructions' => $item['content'],
                    'difficulty' => 'beginner',
                    'language' => 'html',
                    'starter_code' => $item['starter'],
                    'hint' => $item['hint'],
                    'solution' => $item['solution'],
                    'sort_order' => 1,
                ],
            );

            $order++;
        }

        $quiz = Quiz::query()
            ->where('course_id', $course->id)
            ->where('type', 'quiz')
            ->where('title', 'Kuis praktik Bootstrap 5 - pemula')
            ->first();
        if (! $quiz) {
            throw new RuntimeException('Kuis praktik Bootstrap 5 pemula belum tersedia. Jalankan ExpandedCurriculaSeeder terlebih dahulu.');
        }

        foreach (self::LESSONS as $item) {
            $question = Question::query()->firstOrCreate(
                ['quiz_id' => $quiz->id, 'question_text' => $item['question']],
                [
                    'type' => 'multiple_choice',
                    'points' => 1,
                    'explanation' => $item['explanation'],
                ],
            );
            foreach (array_values(array_unique(array_merge([$item['answer']], $item['distractors']))) as $index => $option) {
                $question->options()->firstOrCreate(
                    ['option_text' => $option],
                    ['is_correct' => $index === 0],
                );
            }
        }

        if (str_contains($course->description, 'berisi tiga materi praktik')) {
            $course->update([
                'description' => str_replace(
                    'berisi tiga materi praktik, latihan editor, kuis pemahaman, dan proyek akhir.',
                    'berisi 10 bab, latihan editor, kuis pemahaman, dan proyek akhir.',
                    $course->description,
                ),
            ]);
        }
    }
}
