<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class MysqlDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'mysql-database')->first();
        $instructor = User::whereHas('role', fn ($query) => $query->where('name', 'instruktur'))
            ->orderBy('id')
            ->first();

        if (! $category || ! $instructor) {
            throw new RuntimeException('Jalankan seeder role dan kategori sebelum kurikulum MySQL.');
        }

        $chapters = $this->chapters();
        $course = Course::updateOrCreate(
            ['slug' => 'mysql-database-dari-nol'],
            [
                'category_id' => $category->id,
                'instructor_id' => $instructor->id,
                'title' => 'MySQL Database dari Nol',
                'description' => 'Belajar database relasional, SQL, query, relasi, indeks, dan transaksi dengan MySQL.',
                'level' => 'pemula',
                'is_premium' => false,
                'price' => 0,
                'status' => 'published',
                'duration_minutes' => array_sum(array_column($chapters, 'duration')),
            ],
        );

        foreach ($chapters as $index => $chapter) {
            $sortOrder = $index + 1;
            $module = Module::updateOrCreate(
                ['course_id' => $course->id, 'sort_order' => $sortOrder],
                ['title' => $chapter['title'], 'description' => $chapter['description']],
            );
            Lesson::updateOrCreate(
                ['course_module_id' => $module->id, 'sort_order' => 1],
                [
                    'title' => $chapter['title'],
                    'slug' => $chapter['slug'],
                    'content' => $chapter['content'],
                    'video_url' => null,
                    'duration_minutes' => $chapter['duration'],
                    'is_free' => true,
                ],
            );

            $quiz = Quiz::firstOrCreate(
                [
                    'course_id' => $course->id,
                    'title' => sprintf('Bab %02d - Kuis %s', $sortOrder, $chapter['short_title']),
                ],
                [
                    'description' => 'Kuis untuk memeriksa pemahaman Bab '.$sortOrder.': '.$chapter['short_title'].'.',
                    'type' => 'quiz',
                    'duration_minutes' => 12,
                    'passing_grade' => 70,
                    'attempt_limit' => 3,
                    'shuffle_questions' => true,
                ],
            );
            $this->seedQuestions($quiz, $chapter['questions']);
        }

        $exam = Quiz::firstOrCreate(
            ['course_id' => $course->id, 'title' => 'Ujian Akhir MySQL Database'],
            [
                'description' => 'Ujian komprehensif desain database dan query SQL MySQL.',
                'type' => 'exam',
                'duration_minutes' => 45,
                'passing_grade' => 75,
                'attempt_limit' => 2,
                'shuffle_questions' => true,
            ],
        );
        $this->seedQuestions($exam, $this->finalExamQuestions());

        Assignment::updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Proyek Akhir: Database Sistem Sekolah'],
            [
                'created_by' => $instructor->id,
                'description' => <<<'PROJECT'
Tujuan: merancang database relasional sederhana untuk mengelola siswa, kelas, mata pelajaran, dan pendaftaran.

Persyaratan:
1. Buat tabel siswa, kelas, mata_pelajaran, dan pendaftaran dengan primary key.
2. Tentukan foreign key dan constraint yang sesuai.
3. Gunakan tipe data dan constraint NOT NULL/UNIQUE secara masuk akal.
4. Isi data contoh yang tidak berisi data pribadi nyata.
5. Tulis query untuk daftar siswa per kelas, jumlah siswa per kelas, dan riwayat pendaftaran.
6. Sertakan indeks hanya untuk pola pencarian yang dijelaskan.

Langkah: gambar ERD; tulis DDL; masukkan data contoh; uji query SELECT dan JOIN; uji rollback transaksi; dokumentasikan asumsi dan cara menjalankan.

Tools: MySQL lokal, MySQL Workbench atau client SQL, dan editor teks.

Rubrik (100 poin): model dan relasi 30; constraint 20; query 20; indeks dan transaksi 15; dokumentasi 15.

Pengumpulan: unggah ZIP berisi skrip SQL, diagram ERD, serta README. Jangan menyertakan kredensial atau data pribadi. Instruktur menilai hasil dan memberi feedback melalui halaman pengumpulan tugas.
PROJECT,
                'due_at' => null,
                'max_score' => 100,
            ],
        );
    }

    /**
     * @param array<int, array{string, string, string, string, string}> $questions
     */
    private function seedQuestions(Quiz $quiz, array $questions): void
    {
        foreach ($questions as [$text, $correct, $wrongOne, $wrongTwo, $explanation]) {
            $question = Question::firstOrCreate(
                ['quiz_id' => $quiz->id, 'question_text' => $text],
                ['type' => 'multiple_choice', 'points' => 1, 'explanation' => $explanation],
            );
            if (! $question->options()->exists()) {
                foreach ([[$correct, true], [$wrongOne, false], [$wrongTwo, false]] as [$optionText, $isCorrect]) {
                    $question->options()->create([
                        'option_text' => $optionText,
                        'is_correct' => $isCorrect,
                    ]);
                }
            }
        }
    }

    /**
     * @return array<int, array{title: string, short_title: string, slug: string, description: string, duration: int, content: string, questions: array<int, array{string, string, string, string, string}>}>
     */
    private function chapters(): array
    {
        return [
            [
                'title' => 'Pengenalan Database dan MySQL',
                'short_title' => 'Pengenalan Database',
                'slug' => 'pengenalan-database-mysql',
                'description' => 'Membedakan database, DBMS, tabel, baris, kolom, dan memahami MySQL.',
                'duration' => 25,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Jelaskan fungsi database dan DBMS serta bedakan tabel, record, dan field.

**Prasyarat:** konsep dasar penyimpanan data. **Estimasi:** 25 menit.

## Pengantar dan teori
Database adalah kumpulan data yang terorganisasi. Database Management System (DBMS) menyediakan cara untuk membuat, membaca, memperbarui, menghapus, mengamankan, dan mencadangkan data. MySQL adalah relational DBMS; data disimpan dalam tabel yang dapat dihubungkan melalui key.

Tabel memiliki kolom dengan tipe data dan baris yang berisi record. Relational database membantu mengurangi duplikasi dan menjaga konsistensi melalui constraint serta transaksi. Pilih database berdasarkan pola akses, integritas data, kebutuhan operasional, dan kemampuan tim.

```sql
CREATE DATABASE sekolah
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```
Perintah membuat database dengan dukungan Unicode yang luas.

## Latihan dan ringkasan
Gambarkan data siswa sebagai tabel, pilih kolom yang dibutuhkan, dan identifikasi nilai unik.

Referensi: MySQL 8.4 Reference Manual, "What Is MySQL?".
MARKDOWN,
                'questions' => [
                    ['Apa fungsi database?', 'Menyimpan data yang terorganisasi', 'Mengatur warna halaman', 'Mengganti browser', 'Database menyimpan data terstruktur agar dapat dikelola.'],
                    ['Apa fungsi DBMS?', 'Mengelola akses dan operasi terhadap database', 'Membuat video', 'Menulis CSS', 'DBMS menyediakan operasi dan kontrol data.'],
                    ['MySQL termasuk jenis?', 'Relational DBMS', 'Image editor', 'Browser engine', 'MySQL mengelola data relasional.'],
                    ['Baris tabel biasanya merepresentasikan?', 'Satu record', 'Satu database penuh', 'Satu indeks CSS', 'Baris menyimpan satu record data.'],
                    ['Kolom tabel mendefinisikan?', 'Jenis atribut data', 'Urutan tampilan website', 'Nama server browser', 'Kolom menyatakan field/atribut dan tipe data.'],
                    ['Apa manfaat relasi antar tabel?', 'Menghubungkan data tanpa mengulang semua informasi', 'Menghapus constraint', 'Membuat gambar responsif', 'Relasi mengaitkan record melalui key.'],
                    ['Apa format character set yang umum direkomendasikan untuk teks luas?', 'utf8mb4', 'ascii7-only', 'binary-css', 'utf8mb4 mendukung rentang Unicode luas.'],
                    ['Apa yang dimaksud record?', 'Kumpulan nilai dalam satu baris tabel', 'Nama koneksi saja', 'File konfigurasi', 'Record adalah satu entri baris.'],
                    ['Apa manfaat constraint?', 'Menjaga aturan dan konsistensi data', 'Mengubah HTML otomatis', 'Menghilangkan kebutuhan backup', 'Constraint menegakkan aturan pada database.'],
                    ['Apa pertimbangan pemilihan DBMS?', 'Kebutuhan data, akses, operasional, dan kemampuan tim', 'Hanya warna logo', 'Jumlah heading HTML', 'Pemilihan DBMS harus mengikuti kebutuhan aplikasi.'],
                ],
            ],
            [
                'title' => 'Database dan Table',
                'short_title' => 'Database dan Table',
                'slug' => 'database-dan-table-mysql',
                'description' => 'Membuat database dan tabel dengan tipe data, key, dan constraint dasar.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Buat skema sederhana dan pilih tipe data yang sesuai dengan domain.

**Prasyarat:** pengantar database. **Estimasi:** 35 menit.

## Teori dan subbab
DDL (Data Definition Language) mendefinisikan struktur. `CREATE TABLE` menentukan kolom, tipe, primary key, dan constraint. Gunakan integer untuk ID, `VARCHAR` untuk teks dengan panjang terbatas, `DATE`/`DATETIME` untuk tanggal, dan decimal untuk nilai uang yang memerlukan presisi tetap.

`NOT NULL` mewajibkan nilai; `UNIQUE` mencegah duplikasi; `DEFAULT` memberi nilai awal. Primary key mengidentifikasi baris secara unik. Jangan menaruh data rahasia tanpa pertimbangan proteksi, akses, dan retensi.

```sql
CREATE TABLE siswa (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  email VARCHAR(254) NOT NULL UNIQUE,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Praktik dan ringkasan
Buat tabel kelas dan mata pelajaran. Jelaskan alasan setiap tipe data dan constraint yang dipilih.

Referensi: MySQL Reference Manual, "CREATE TABLE Statement".
MARKDOWN,
                'questions' => [
                    ['Perintah untuk membuat tabel adalah?', 'CREATE TABLE', 'MAKE ROW', 'ADD DATABASE', 'CREATE TABLE mendefinisikan tabel.'],
                    ['Apa fungsi primary key?', 'Mengidentifikasi baris secara unik', 'Mengurutkan semua database otomatis', 'Menyimpan query terakhir', 'Primary key memiliki nilai unik per record.'],
                    ['Constraint NOT NULL berarti?', 'Kolom harus memiliki nilai', 'Nilai selalu nol', 'Kolom otomatis dihapus', 'NOT NULL menolak nilai NULL.'],
                    ['Constraint UNIQUE memastikan?', 'Nilai kolom atau kombinasi tidak duplikat', 'Kolom selalu berisi teks', 'Tabel punya satu baris', 'UNIQUE mencegah duplikasi sesuai cakupannya.'],
                    ['Tipe data sesuai untuk teks dengan panjang terbatas?', 'VARCHAR', 'BOOLEAN-COLUMN', 'JSON-HTML', 'VARCHAR menyimpan string dengan batas panjang.'],
                    ['Tipe data yang cocok untuk nominal presisi tetap?', 'DECIMAL', 'FLOAT saja untuk semua kasus uang', 'BLOB', 'DECIMAL menyimpan angka presisi tetap.'],
                    ['Apa fungsi DEFAULT?', 'Memberi nilai saat nilai tidak ditentukan', 'Menghapus nilai duplikat', 'Membuat foreign key', 'DEFAULT menjadi nilai awal jika tidak diberikan.'],
                    ['Perintah DDL digunakan untuk?', 'Mendefinisikan struktur database', 'Mengatur warna', 'Mengirim HTTP request', 'DDL mencakup pembuatan dan perubahan struktur.'],
                    ['Apa kegunaan AUTO_INCREMENT pada primary key integer?', 'Menghasilkan nilai ID berikutnya secara otomatis', 'Mengacak semua isi baris', 'Mengenkripsi ID', 'AUTO_INCREMENT menghasilkan nilai bertambah untuk kolom.'],
                    ['Mengapa tipe data harus dipilih berdasarkan domain?', 'Untuk menjaga validitas, kapasitas, dan operasi data', 'Agar query tidak perlu diuji', 'Supaya semua kolom menjadi teks', 'Tipe yang tepat membantu integritas dan efisiensi.'],
                ],
            ],
            [
                'title' => 'SQL Dasar dan SELECT',
                'short_title' => 'SQL dan SELECT',
                'slug' => 'sql-dasar-select-mysql',
                'description' => 'Menulis query SELECT untuk mengambil kolom dan baris yang dibutuhkan.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Ambil data dengan SELECT, pilih kolom eksplisit, dan batasi jumlah baris saat eksplorasi.

**Prasyarat:** database dan tabel. **Estimasi:** 30 menit.

## Teori dan subbab
`SELECT` membaca data. `FROM` menentukan tabel sumber. Sebutkan kolom yang dibutuhkan daripada memakai `SELECT *` pada kode aplikasi; ini membuat kontrak lebih jelas dan menghindari pengambilan data berlebihan. `LIMIT` membatasi jumlah baris yang dikembalikan.

Query bisa memakai alias dengan `AS`. SQL tidak menjamin urutan baris tanpa `ORDER BY`. Hindari menampilkan data pribadi yang tidak diperlukan. Pada aplikasi, nilai parameter query harus diikat menggunakan prepared statement.

```sql
SELECT id, nama, email
FROM siswa
ORDER BY nama
LIMIT 20;
```
Query membaca tiga kolom, mengurutkan, dan membatasi hasil.

## Latihan dan ringkasan
Ambil lima siswa dengan nama terurut, lalu buat query yang hanya mengambil ID dan nama untuk daftar ringkas.

Referensi: MySQL Reference Manual, "SELECT Statement".
MARKDOWN,
                'questions' => [
                    ['Perintah untuk membaca data adalah?', 'SELECT', 'INSERT', 'DROP', 'SELECT mengambil baris dari tabel.'],
                    ['Klausa sumber tabel pada query adalah?', 'FROM', 'INTO', 'VALUES', 'FROM menentukan tabel atau sumber data.'],
                    ['Mengapa kolom eksplisit sering lebih baik dari SELECT *?', 'Mengurangi data berlebih dan memperjelas kontrak', 'SELECT * selalu invalid', 'SELECT * menghapus tabel', 'Kolom eksplisit menghindari pengambilan field yang tidak diperlukan.'],
                    ['Klausa untuk mengurutkan hasil adalah?', 'ORDER BY', 'GROUP INTO', 'SORT TABLE', 'ORDER BY menyatakan urutan hasil.'],
                    ['Apa yang dijamin tanpa ORDER BY?', 'Urutan baris tidak dijamin', 'Urutan selalu alfabetis', 'ID selalu menurun', 'Database tidak menjanjikan urutan tanpa ORDER BY.'],
                    ['Klausa untuk membatasi hasil MySQL adalah?', 'LIMIT', 'CAP', 'TOPIC', 'LIMIT membatasi jumlah row yang dihasilkan.'],
                    ['Apa kegunaan AS pada SELECT?', 'Memberi alias kolom atau ekspresi', 'Menambah primary key', 'Menghapus index', 'AS menetapkan alias output query.'],
                    ['Apa yang dilakukan SELECT id, nama FROM siswa?', 'Membaca kolom id dan nama dari tabel siswa', 'Menghapus dua kolom', 'Membuat database', 'SELECT memilih kolom dari tabel.'],
                    ['Data pribadi yang tidak diperlukan sebaiknya?', 'Tidak diambil atau ditampilkan', 'Selalu dicetak semua', 'Dimasukkan ke URL', 'Data minimization mengurangi paparan yang tidak perlu.'],
                    ['Bagaimana mengirim nilai pengguna pada query aplikasi?', 'Gunakan prepared statement dan parameter binding', 'Konkatenasi mentah ke SQL', 'Sisipkan ke nama tabel', 'Parameter binding memisahkan nilai dari sintaks query.'],
                ],
            ],
            [
                'title' => 'WHERE, ORDER BY, dan LIMIT',
                'short_title' => 'Filter dan Urutan',
                'slug' => 'where-order-limit-mysql',
                'description' => 'Menyaring hasil dan membuat pagination yang stabil.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Filter baris dengan WHERE dan susun hasil secara deterministik.

**Prasyarat:** SELECT. **Estimasi:** 30 menit.

## Teori dan subbab
`WHERE` memilih baris berdasarkan kondisi. Operator meliputi `=`, `<>`, `>`, `BETWEEN`, `IN`, dan `LIKE`. Nilai NULL diperiksa memakai `IS NULL`, bukan `= NULL`. Kombinasikan kondisi dengan `AND`/`OR` dan gunakan tanda kurung agar prioritas jelas.

`ORDER BY` dapat mengurutkan naik (`ASC`) atau turun (`DESC`). Pagination berbasis `LIMIT` sebaiknya memiliki urutan stabil, umumnya ditambah primary key sebagai pemecah nilai sama. Untuk aplikasi, bind nilai filter dan batasi sorting column pada allowlist.

```sql
SELECT id, nama
FROM siswa
WHERE status = ?
ORDER BY nama ASC, id ASC
LIMIT 20;
```
Placeholder `?` diikat melalui prepared statement, bukan diganti dengan konkatenasi.

## Latihan dan ringkasan
Filter siswa aktif, urutkan nama dan ID, lalu ambil satu halaman data. Uji filter yang tidak menghasilkan baris.

Referensi: MySQL Reference Manual, "SELECT Statement".
MARKDOWN,
                'questions' => [
                    ['Apa fungsi WHERE?', 'Menyaring baris berdasarkan kondisi', 'Membuat tabel baru', 'Menghapus database', 'WHERE memilih row yang memenuhi kondisi.'],
                    ['Cara memeriksa nilai NULL adalah?', 'IS NULL', '= NULL', 'LIKE NULL', 'NULL diuji dengan IS NULL atau IS NOT NULL.'],
                    ['Apa arti ORDER BY nama DESC?', 'Mengurutkan nama menurun', 'Menghapus nama duplikat', 'Membatasi dua baris', 'DESC mengurutkan secara descending.'],
                    ['Apa fungsi IN pada kondisi?', 'Mencocokkan nilai terhadap daftar nilai', 'Membuat index otomatis', 'Mengubah tipe kolom', 'IN menguji apakah nilai berada di himpunan.'],
                    ['Apa fungsi LIKE?', 'Mencocokkan pola teks', 'Membuat tabel relasi', 'Mengunci transaksi', 'LIKE dipakai untuk pencocokan pola string.'],
                    ['Mengapa pagination memerlukan order stabil?', 'Agar batas halaman tidak berubah-ubah secara tak terduga', 'Agar query selalu menghapus data', 'Supaya SQL tidak perlu SELECT', 'Urutan deterministik mengurangi item berpindah antarhalaman.'],
                    ['Apa operator logika untuk kedua kondisi benar?', 'AND', 'OR', 'NOT', 'AND memerlukan kedua operand benar.'],
                    ['Apa risiko membolehkan nama kolom sort mentah dari pengguna?', 'Identifier query tidak aman atau tidak valid', 'Nilai otomatis di-hash', 'LIMIT hilang', 'Identifier harus dipilih dari allowlist karena tidak bisa dibind sebagai nilai biasa.'],
                    ['Apa fungsi LIMIT 20?', 'Membatasi hasil maksimal menjadi 20 baris', 'Membatasi kolom menjadi 20', 'Mengunci 20 tabel', 'LIMIT mengatur jumlah baris hasil.'],
                    ['Bagaimana mengirim nilai filter aplikasi dengan aman?', 'Bind sebagai parameter prepared statement', 'Gabungkan string input ke SQL', 'Masukkan input di ORDER BY', 'Parameter binding memisahkan nilai dari query.'],
                ],
            ],
            [
                'title' => 'INSERT, UPDATE, dan DELETE',
                'short_title' => 'Perubahan Data',
                'slug' => 'insert-update-delete-mysql',
                'description' => 'Menambah, mengubah, dan menghapus data dengan kondisi dan pemeriksaan yang tepat.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Gunakan perintah DML untuk mengubah data dan mencegah perubahan tak sengaja.

**Prasyarat:** SELECT dan constraint tabel. **Estimasi:** 35 menit.

## Teori dan subbab
`INSERT` menambahkan baris. Sebutkan kolom secara eksplisit. `UPDATE` mengubah kolom pada baris yang memenuhi `WHERE`; tanpa WHERE, semua baris tabel dapat berubah. `DELETE` menghapus baris sesuai kondisi; pratinjau target dengan SELECT sebelum operasi berisiko.

Gunakan prepared statements untuk nilai eksternal. Untuk perubahan penting, jalankan dalam transaction agar dapat rollback bila terjadi kesalahan. Backup dan izin database yang tepat tetap penting; jangan jalankan operasi massal pada data produksi tanpa rencana.

```sql
UPDATE siswa
SET nama = ?
WHERE id = ?;
```
Kondisi ID membatasi baris yang diubah; parameter diikat oleh aplikasi.

## Latihan dan ringkasan
Tambahkan record contoh, ubah satu field dengan primary key, lalu hapus hanya record latihan. Verifikasi setiap langkah dengan SELECT.

Referensi: MySQL Reference Manual, "INSERT", "UPDATE", dan "DELETE Statements".
MARKDOWN,
                'questions' => [
                    ['Perintah untuk menambahkan baris adalah?', 'INSERT', 'SELECT', 'ALTER', 'INSERT menambah row.'],
                    ['Perintah untuk mengubah nilai baris adalah?', 'UPDATE', 'CREATE', 'DESCRIBE', 'UPDATE memodifikasi record yang dipilih.'],
                    ['Perintah untuk menghapus baris adalah?', 'DELETE', 'DROP COLUMN', 'SELECT', 'DELETE menghapus row dari tabel.'],
                    ['Apa risiko UPDATE tanpa WHERE?', 'Semua baris dapat berubah', 'Query selalu tidak berjalan', 'Database otomatis rollback', 'Tanpa kondisi, UPDATE berlaku pada seluruh tabel.'],
                    ['Apa risiko DELETE tanpa WHERE?', 'Semua baris dapat terhapus', 'Hanya satu kolom terhapus', 'Index selalu dibuat', 'DELETE tanpa kondisi dapat menghapus semua row.'],
                    ['Apa praktik sebelum perubahan data berisiko?', 'Pratinjau target dengan SELECT dan siapkan rencana rollback', 'Jalankan langsung di produksi', 'Hapus backup', 'Verifikasi target mengurangi perubahan yang tidak disengaja.'],
                    ['Mengapa kolom INSERT sebaiknya disebut eksplisit?', 'Membuat maksud jelas dan mengurangi ketergantungan urutan skema', 'Agar tabel tidak punya key', 'Supaya SQL menjadi HTML', 'Daftar kolom eksplisit lebih tahan perubahan skema.'],
                    ['Apa fungsi transaction pada perubahan terkait?', 'Memungkinkan commit atau rollback sebagai satu unit', 'Mempercepat CSS', 'Membuat user MySQL', 'Transaction menjaga perubahan atomik sesuai kebutuhan.'],
                    ['Bagaimana melindungi nilai input pada UPDATE?', 'Gunakan prepared statement dan bind parameter', 'Konkatenasi mentah', 'Escape hanya di browser', 'Parameter binding menjaga input sebagai nilai data.'],
                    ['Bagaimana memverifikasi UPDATE selesai benar?', 'Baca kembali baris yang dituju', 'Hanya lihat tombol ditekan', 'Hapus tabel', 'SELECT setelah perubahan memastikan nilai yang tersimpan.'],
                ],
            ],
            [
                'title' => 'Agregasi dan GROUP BY',
                'short_title' => 'Agregasi dan GROUP BY',
                'slug' => 'agregasi-group-by-mysql',
                'description' => 'Menghitung ringkasan kelompok data dengan fungsi agregat dan HAVING.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Hitung ringkasan data dengan COUNT, SUM, AVG, MIN, MAX, dan kelompokkan hasil dengan GROUP BY.

**Prasyarat:** SELECT, WHERE, dan tipe data. **Estimasi:** 30 menit.

## Teori dan subbab
Fungsi agregat merangkum banyak baris. `COUNT(*)` menghitung baris; `SUM` menjumlah nilai; `AVG` menghitung rata-rata; `MIN` dan `MAX` mencari nilai minimum serta maksimum. `GROUP BY` membuat satu hasil agregat per kelompok.

`WHERE` menyaring baris sebelum pengelompokan; `HAVING` menyaring kelompok setelah agregasi. Kolom yang tidak diagregasi di SELECT umumnya harus termasuk dalam GROUP BY saat mode SQL ketat aktif.

```sql
SELECT kelas_id, COUNT(*) AS jumlah_siswa
FROM siswa
GROUP BY kelas_id
HAVING COUNT(*) >= 10;
```
Query menghasilkan jumlah siswa per kelas, lalu memilih kelompok dengan sedikitnya sepuluh siswa.

## Latihan dan ringkasan
Hitung jumlah pendaftaran per kelas dan urutkan dari yang terbanyak. Bandingkan filter sebelum dan sesudah agregasi.

Referensi: MySQL Reference Manual, "Aggregate Function Descriptions".
MARKDOWN,
                'questions' => [
                    ['Fungsi untuk menghitung jumlah baris adalah?', 'COUNT(*)', 'TOTAL_ROWS()', 'SUM(*)', 'COUNT(*) menghitung baris dalam kelompok.'],
                    ['Fungsi untuk menjumlah nilai numerik adalah?', 'SUM', 'AVG', 'COUNT', 'SUM menjumlah nilai.'],
                    ['Apa hasil AVG?', 'Nilai rata-rata', 'Jumlah record', 'Nilai maksimum', 'AVG menghitung rata-rata.'],
                    ['Apa fungsi GROUP BY?', 'Mengelompokkan baris untuk agregasi', 'Mengurutkan semua kolom saja', 'Menghapus baris duplikat', 'GROUP BY membentuk kelompok berdasarkan nilai kolom.'],
                    ['Klausa untuk memfilter baris sebelum agregasi adalah?', 'WHERE', 'HAVING', 'LIMIT', 'WHERE bekerja pada baris sebelum pengelompokan.'],
                    ['Klausa untuk memfilter kelompok setelah agregasi adalah?', 'HAVING', 'WHERE', 'FROM', 'HAVING mengevaluasi kondisi kelompok hasil agregasi.'],
                    ['Fungsi untuk mencari nilai tertinggi adalah?', 'MAX', 'MIN', 'AVG', 'MAX mengembalikan nilai maksimum.'],
                    ['Apa hasil umum SELECT kelas_id, COUNT(*) ... GROUP BY kelas_id?', 'Satu ringkasan per kelas', 'Satu baris per semua kolom database', 'Tabel baru otomatis', 'GROUP BY menghasilkan satu row agregat per nilai kelas.'],
                    ['Dalam mode SQL ketat, kolom non-agregat SELECT perlu?', 'Termasuk dalam GROUP BY', 'Selalu dihapus', 'Diganti menjadi LIMIT', 'Kolom yang tidak diagregasi harus konsisten dengan pengelompokan.'],
                    ['Apa fungsi MIN?', 'Mengembalikan nilai terkecil', 'Menghitung rata-rata', 'Menghitung jumlah kolom', 'MIN memilih nilai minimum.'],
                ],
            ],
            [
                'title' => 'JOIN',
                'short_title' => 'JOIN',
                'slug' => 'join-mysql',
                'description' => 'Menggabungkan data berelasi dengan INNER JOIN dan LEFT JOIN.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Gabungkan baris antar tabel melalui key dan pahami perbedaan INNER JOIN dengan LEFT JOIN.

**Prasyarat:** SELECT, primary key, dan foreign key. **Estimasi:** 35 menit.

## Teori dan subbab
JOIN menggabungkan kolom dari tabel berdasarkan kondisi relasi. `INNER JOIN` mengembalikan pasangan yang cocok pada kedua sisi. `LEFT JOIN` mempertahankan semua baris tabel kiri; kolom tabel kanan menjadi NULL bila tidak ada pasangan. Tulis alias tabel agar query panjang lebih mudah dibaca.

Kondisi `ON` menyatakan hubungan key. Hindari menggabungkan tabel tanpa kondisi yang benar karena dapat menghasilkan perkalian baris. Periksa cardinality dan uji hasil dengan data kecil.

```sql
SELECT s.nama, k.nama AS kelas
FROM siswa AS s
LEFT JOIN kelas AS k ON k.id = s.kelas_id;
```
LEFT JOIN tetap menampilkan siswa yang belum memiliki kelas terkait.

## Latihan dan ringkasan
Gabungkan siswa dan kelas, lalu cari siswa tanpa kelas. Jelaskan mengapa baris tanpa pasangan tetap muncul.

Referensi: MySQL Reference Manual, "JOIN Clause".
MARKDOWN,
                'questions' => [
                    ['Apa hasil INNER JOIN?', 'Baris yang memiliki pasangan cocok di kedua sisi', 'Semua baris tabel kiri selalu', 'Semua tabel database', 'INNER JOIN mempertahankan kecocokan berdasarkan ON.'],
                    ['Apa yang dipertahankan LEFT JOIN?', 'Semua baris dari tabel kiri', 'Hanya tabel kanan', 'Hanya baris dengan semua kolom non-NULL', 'LEFT JOIN mempertahankan baris tabel kiri.'],
                    ['Di mana kondisi relasi JOIN ditulis?', 'ON', 'LIMIT', 'DEFAULT', 'ON menentukan pasangan kolom relasi.'],
                    ['Apa nilai kolom kanan untuk baris tanpa pasangan pada LEFT JOIN?', 'NULL', '0 selalu', 'String kosong selalu', 'Kolom sisi kanan bernilai NULL bila tidak ada kecocokan.'],
                    ['Mengapa alias tabel berguna?', 'Memendekkan dan memperjelas referensi tabel', 'Menghapus foreign key', 'Mengubah tipe kolom', 'Alias mempermudah query multi-tabel.'],
                    ['Apa risiko JOIN tanpa kondisi relasi yang benar?', 'Hasil dapat menjadi perkalian baris yang tidak diinginkan', 'Query otomatis transaction', 'Primary key berubah', 'Tanpa kondisi cocok hasil dapat berupa Cartesian product.'],
                    ['Bagaimana mencari siswa tanpa kelas dengan LEFT JOIN?', 'Filter kolom key kelas yang bernilai NULL', 'Gunakan ORDER BY NULL', 'Hapus kelas', 'Kolom kanan NULL menunjukkan tidak ada pasangan.'],
                    ['Foreign key biasanya dihubungkan ke?', 'Primary key atau unique key tabel yang dirujuk', 'Nama CSS', 'Nilai acak', 'Foreign key merujuk key yang dijaga unik.'],
                    ['Apa arti cardinality relasi?', 'Jumlah keterkaitan antar entitas', 'Ukuran font tabel', 'Jumlah database di server', 'Cardinality menggambarkan hubungan jumlah record.'],
                    ['Apa cara menguji query JOIN?', 'Gunakan data kecil yang mencakup pasangan dan tanpa pasangan', 'Hanya jalankan pada data produksi', 'Hilangkan ON', 'Kasus data kecil membantu memeriksa semantik join.'],
                ],
            ],
            [
                'title' => 'Relasi dan Normalisasi Dasar',
                'short_title' => 'Relasi',
                'slug' => 'relasi-normalisasi-mysql',
                'description' => 'Mendesain relasi one-to-one, one-to-many, many-to-many, dan mengurangi duplikasi.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Kenali pola relasi dan tempatkan foreign key sesuai cardinality data.

**Prasyarat:** tabel, primary key, dan JOIN. **Estimasi:** 35 menit.

## Teori dan subbab
Relasi one-to-many umumnya menyimpan foreign key pada sisi banyak. Many-to-many menggunakan tabel penghubung berisi dua foreign key dan constraint unik gabungan. One-to-one dapat memakai foreign key unik. Desain yang baik mengurangi data berulang dan menjaga referensi tetap valid.

Normalisasi dasar memisahkan fakta yang berbeda agar update tidak perlu dilakukan di banyak tempat. Denormalisasi kadang dipilih untuk performa setelah kebutuhan diukur, dengan konsistensi sebagai pertimbangan.

```sql
CREATE TABLE pendaftaran (
  siswa_id BIGINT UNSIGNED NOT NULL,
  kelas_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (siswa_id, kelas_id),
  FOREIGN KEY (siswa_id) REFERENCES siswa(id),
  FOREIGN KEY (kelas_id) REFERENCES kelas(id)
);
```
Tabel penghubung memodelkan relasi many-to-many dan mencegah pasangan duplikat.

## Latihan dan ringkasan
Modelkan siswa yang dapat memilih banyak mata pelajaran dan satu mata pelajaran yang dapat diikuti banyak siswa.

Referensi: MySQL Reference Manual, "FOREIGN KEY Constraints".
MARKDOWN,
                'questions' => [
                    ['Foreign key pada relasi one-to-many biasanya berada di?', 'Tabel sisi many', 'Tabel yang selalu paling besar di alfabet', 'Database sistem', 'Setiap record sisi many menunjuk satu record sisi one.'],
                    ['Relasi many-to-many biasanya memerlukan?', 'Tabel penghubung', 'Satu kolom teks berisi semua ID', 'Tidak ada key', 'Tabel junction menyimpan pasangan foreign key.'],
                    ['Apa manfaat foreign key?', 'Menjaga referential integrity', 'Mengubah query menjadi JSON', 'Menyembunyikan kolom', 'Foreign key membantu mencegah referensi ke record yang tidak valid.'],
                    ['Primary key gabungan pada tabel penghubung dapat mencegah?', 'Pasangan relasi duplikat', 'Semua JOIN', 'Penggunaan transaction', 'Kombinasi key unik menjaga pasangan tidak berulang.'],
                    ['Apa tujuan normalisasi dasar?', 'Mengurangi redundansi dan anomali data', 'Menduplikasi semua nilai', 'Menghilangkan semua relasi', 'Normalisasi memisahkan fakta untuk konsistensi.'],
                    ['Di mana FK many-to-many disimpan?', 'Dalam tabel junction', 'Di file CSS', 'Hanya di browser', 'Tabel junction menghubungkan dua entitas.'],
                    ['One-to-one dapat dijaga dengan FK yang?', 'UNIQUE', 'Selalu NULL', 'Tanpa index', 'UNIQUE membatasi satu relasi per target pada sisi tersebut.'],
                    ['Apa risiko menyimpan daftar ID dalam satu kolom teks?', 'Relasi sulit divalidasi dan di-query', 'FK otomatis terbentuk', 'Database menjadi normalized', 'Nilai gabungan menghilangkan struktur relasional.'],
                    ['Kapan denormalisasi patut dipertimbangkan?', 'Setelah kebutuhan performa diukur dan konsistensi dirancang', 'Sebelum ada skema', 'Untuk menghindari backup', 'Denormalisasi adalah tradeoff terukur, bukan default.'],
                    ['Apa yang dijaga referential integrity?', 'Konsistensi hubungan antar record', 'Urutan CSS', 'Bahasa UI', 'Referensi antar tabel tetap menunjuk data yang valid.'],
                ],
            ],
            [
                'title' => 'Index dan Query Performance',
                'short_title' => 'Index',
                'slug' => 'index-performance-mysql',
                'description' => 'Memahami indeks, tradeoff penulisan, dan membaca rencana query dasar.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Jelaskan manfaat dan biaya indeks serta gunakan EXPLAIN untuk memeriksa rencana query.

**Prasyarat:** SELECT, WHERE, dan relasi. **Estimasi:** 35 menit.

## Teori dan subbab
Index membantu DBMS menemukan baris tanpa memindai seluruh tabel pada sebagian pola query. Primary key umumnya memiliki indeks; indeks tambahan dapat dibuat pada kolom yang sering dipakai filter, join, atau pengurutan sesuai workload.

Indeks membutuhkan ruang dan membuat INSERT/UPDATE/DELETE lebih mahal karena struktur indeks juga harus diperbarui. Indeks gabungan mengikuti urutan kolom dan pola prefix. Gunakan `EXPLAIN` untuk memeriksa rencana, lalu ukur dengan data yang representatif; jangan menambah indeks secara membabi buta.

```sql
CREATE INDEX idx_siswa_email ON siswa (email);
EXPLAIN SELECT id, nama FROM siswa WHERE email = 'uji@example.test';
```
Index berguna bila sesuai dengan kondisi pencarian dan selectivity data.

## Latihan dan ringkasan
Jalankan EXPLAIN sebelum dan sesudah indeks pada tabel latihan. Catat perubahan estimasi dan biaya tulis.

Referensi: MySQL Reference Manual, "Optimization and Indexes".
MARKDOWN,
                'questions' => [
                    ['Apa manfaat utama index?', 'Mempercepat pencarian pada pola query tertentu', 'Menghapus kebutuhan primary key', 'Memastikan semua query instan', 'Index membantu menemukan data lebih efisien untuk kondisi tertentu.'],
                    ['Apa biaya tambahan index?', 'Ruang penyimpanan dan biaya operasi tulis', 'Menghapus backup', 'Membuat HTML lebih besar', 'Index perlu dipelihara saat data berubah.'],
                    ['Perintah untuk melihat rencana eksekusi query adalah?', 'EXPLAIN', 'DESCRIBE HTML', 'PLAN CSS', 'EXPLAIN menampilkan rencana query.'],
                    ['Kolom index sebaiknya dipilih berdasarkan?', 'Pola query dan workload terukur', 'Urutan alfabet nama kolom', 'Semua kolom tanpa analisis', 'Index harus sesuai kondisi filter/join/order yang nyata.'],
                    ['Apa yang dimaksud composite index?', 'Index pada beberapa kolom', 'Index pada semua database server', 'Index visual', 'Composite index melibatkan lebih dari satu kolom.'],
                    ['Mengapa urutan kolom pada composite index penting?', 'Pola prefix dan susunan query memengaruhi pemanfaatan index', 'Urutan tidak pernah berpengaruh', 'Menentukan password', 'Aturan leftmost prefix memengaruhi pemakaian index gabungan.'],
                    ['Apakah menambah index selalu mempercepat semua operasi?', 'Tidak', 'Ya', 'Hanya pada DELETE', 'Index membantu baca tertentu tetapi menambah biaya tulis/ruang.'],
                    ['Apa arti full table scan?', 'Membaca banyak atau seluruh baris tabel', 'Menghapus semua baris', 'Mencadangkan tabel', 'Scan membaca baris untuk menemukan kecocokan tanpa akses index efektif.'],
                    ['Apa cara menilai dampak index?', 'Bandingkan EXPLAIN dan pengukuran dengan data representatif', 'Menilai dari nama index', 'Menghapus seluruh data', 'Pengukuran harus memakai pola dan volume yang relevan.'],
                    ['Index tambahan perlu dipertimbangkan untuk?', 'Kolom yang sering dipakai filter atau join setelah evaluasi', 'Setiap kolom tanpa pengecualian', 'Kolom komentar saja', 'Pola akses nyata menentukan kandidat index.'],
                ],
            ],
            [
                'title' => 'Transaction',
                'short_title' => 'Transaction',
                'slug' => 'transaction-mysql',
                'description' => 'Menggunakan transaksi, commit, rollback, dan memahami prinsip ACID.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Kelompokkan perubahan terkait dalam transaction dan jelaskan commit serta rollback.

**Prasyarat:** DML, relasi, dan constraint. **Estimasi:** 35 menit.

## Teori dan subbab
Transaction mengelompokkan operasi sebagai satu unit logis. Prinsip ACID meliputi atomicity, consistency, isolation, dan durability. `START TRANSACTION` memulai unit; `COMMIT` menyimpan; `ROLLBACK` membatalkan perubahan yang belum di-commit.

Transaction tidak menggantikan validasi, authorization, backup, atau desain constraint. Jaga durasi transaction tetap wajar agar lock tidak ditahan lama. Engine tabel harus mendukung transaction, seperti InnoDB. Uji rollback dan penanganan exception di aplikasi.

```sql
START TRANSACTION;
UPDATE rekening SET saldo = saldo - 10000 WHERE id = 1;
UPDATE rekening SET saldo = saldo + 10000 WHERE id = 2;
COMMIT;
```
Transfer harus memeriksa kedua perubahan berhasil sebelum commit.

## Latihan dan ringkasan
Simulasikan dua perubahan terkait dalam tabel latihan. Paksa kegagalan pada operasi kedua dan pastikan operasi pertama di-rollback.

Referensi: MySQL Reference Manual, "InnoDB and ACID Model".
MARKDOWN,
                'questions' => [
                    ['Apa tujuan transaction?', 'Mengelompokkan perubahan terkait sebagai satu unit', 'Mengubah tampilan halaman', 'Membuat akun database otomatis', 'Transaction menjaga operasi terkait sebagai unit logis.'],
                    ['Apa fungsi COMMIT?', 'Menyimpan perubahan transaction', 'Menghapus seluruh tabel', 'Memulai server', 'COMMIT menetapkan perubahan.'],
                    ['Apa fungsi ROLLBACK?', 'Membatalkan perubahan yang belum di-commit', 'Membuat index', 'Mengurutkan row', 'ROLLBACK mengembalikan transaksi aktif ke kondisi sebelumnya.'],
                    ['Apa arti atomicity?', 'Semua perubahan unit berhasil atau dibatalkan', 'Query harus selalu cepat', 'Data selalu teks', 'Atomicity memastikan all-or-nothing.'],
                    ['Engine MySQL yang mendukung transaksi secara umum adalah?', 'InnoDB', 'CSV file', 'CSS engine', 'InnoDB mendukung transaksi dan foreign key.'],
                    ['Apa risiko transaction terlalu lama?', 'Lock tertahan dan resource digunakan lebih lama', 'HTML berubah', 'Index hilang otomatis', 'Transaction panjang dapat mengganggu konkurensi.'],
                    ['Apakah transaction menggantikan authorization?', 'Tidak', 'Ya', 'Hanya pada INSERT', 'Hak akses tetap harus diperiksa oleh aplikasi/database.'],
                    ['Kapan commit dilakukan?', 'Setelah semua operasi unit berhasil dan tervalidasi', 'Sebelum operasi pertama', 'Setiap kali membuka halaman', 'Commit menetapkan seluruh perubahan yang diinginkan.'],
                    ['Prinsip isolation berkaitan dengan?', 'Interaksi transaksi bersamaan', 'Format warna', 'Nama kolom', 'Isolation mengatur bagaimana transaksi berinteraksi.'],
                    ['Apa yang harus diuji pada transaction aplikasi?', 'Keberhasilan, exception, dan rollback', 'Hanya warna tombol', 'Jumlah gambar', 'Kegagalan di tengah unit harus ditangani konsisten.'],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array{string, string, string, string, string}>
     */
    private function finalExamQuestions(): array
    {
        return [
            ['MySQL termasuk?', 'Relational DBMS', 'Browser', 'Markup language', 'MySQL adalah sistem manajemen database relasional.'],
            ['Apa fungsi DBMS?', 'Mengelola penyimpanan dan operasi database', 'Menyusun CSS', 'Menjalankan gambar', 'DBMS mengelola data dan aksesnya.'],
            ['Perintah untuk membuat tabel?', 'CREATE TABLE', 'SELECT TABLE', 'ADD ROW', 'CREATE TABLE mendefinisikan tabel baru.'],
            ['Primary key digunakan untuk?', 'Mengidentifikasi baris secara unik', 'Mengurutkan CSS', 'Menyimpan query', 'Primary key unik mengidentifikasi record.'],
            ['Tipe yang cocok untuk nominal presisi tetap?', 'DECIMAL', 'FLOAT selalu', 'TEXT', 'DECIMAL menghindari pembulatan floating point untuk angka uang.'],
            ['Perintah untuk membaca data?', 'SELECT', 'UPDATE', 'DROP', 'SELECT mengambil data.'],
            ['Apa yang dijamin tanpa ORDER BY?', 'Urutan hasil tidak dijamin', 'Urutan alfabetis', 'ID ascending otomatis', 'SQL tidak menjamin urutan tanpa ORDER BY.'],
            ['Cara memeriksa NULL?', 'IS NULL', '= NULL', 'IN NULL', 'NULL diuji menggunakan IS NULL.'],
            ['Risiko UPDATE tanpa WHERE?', 'Semua baris dapat berubah', 'Tabel otomatis aman', 'Query menjadi SELECT', 'Tanpa WHERE semua row dapat diperbarui.'],
            ['Prepared statement berguna untuk?', 'Memisahkan nilai input dari sintaks SQL', 'Mengganti foreign key', 'Menghapus transaksi', 'Parameter binding membantu mencegah SQL injection.'],
            ['INNER JOIN mengembalikan?', 'Baris yang cocok pada kedua tabel', 'Semua baris kiri tanpa pengecualian', 'Semua database', 'INNER JOIN mempertahankan pasangan yang cocok.'],
            ['LEFT JOIN mempertahankan?', 'Semua baris tabel kiri', 'Hanya baris kanan', 'Hanya baris non-NULL kanan', 'LEFT JOIN mempertahankan sisi kiri.'],
            ['Many-to-many biasanya dimodelkan dengan?', 'Tabel penghubung', 'Satu kolom berisi daftar ID teks', 'Tanpa key', 'Tabel junction menghubungkan dua entitas.'],
            ['Foreign key membantu menjaga?', 'Referential integrity', 'Kualitas gambar', 'Urutan CSS', 'FK menjaga hubungan referensial.'],
            ['Apa tradeoff index?', 'Baca tertentu lebih cepat, tulis dan storage bertambah', 'Semua operasi selalu cepat', 'Semua constraint hilang', 'Index memerlukan ruang dan pemeliharaan saat write.'],
            ['Perintah untuk memeriksa query plan?', 'EXPLAIN', 'COMMIT', 'ESCAPE', 'EXPLAIN menunjukkan rencana eksekusi.'],
            ['Apa fungsi START TRANSACTION?', 'Memulai unit perubahan transaksional', 'Menghapus database', 'Mengubah password', 'START TRANSACTION membuka transaksi.'],
            ['Apa fungsi ROLLBACK?', 'Membatalkan perubahan belum commit', 'Menambahkan data', 'Membuat foreign key', 'ROLLBACK membatalkan transaksi aktif.'],
            ['Prinsip ACID yang mencakup all-or-nothing adalah?', 'Atomicity', 'Isolation', 'Durability', 'Atomicity memastikan perubahan semua atau tidak sama sekali.'],
            ['Mengapa transaction harus dijaga tetap singkat?', 'Mengurangi lock dan gangguan pada transaksi lain', 'Agar tidak perlu index', 'Supaya kolom menjadi nullable', 'Transaction panjang dapat menahan lock dan resource.'],
        ];
    }
}
