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

class PhpProgrammingSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'php-programming')->first();
        $instructor = User::whereHas('role', fn ($query) => $query->where('name', 'instruktur'))
            ->orderBy('id')
            ->first();

        if (! $category || ! $instructor) {
            throw new RuntimeException('Jalankan seeder role dan kategori sebelum kurikulum PHP.');
        }

        $chapters = $this->chapters();
        $course = Course::updateOrCreate(
            ['slug' => 'php-programming-dari-nol'],
            [
                'category_id' => $category->id,
                'instructor_id' => $instructor->id,
                'title' => 'PHP Programming dari Nol',
                'description' => 'Belajar PHP untuk web server dari sintaks dasar sampai form, session, OOP, dan PDO.',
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
            ['course_id' => $course->id, 'title' => 'Ujian Akhir PHP Programming'],
            [
                'description' => 'Ujian komprehensif PHP dari sintaks dasar hingga akses database yang aman.',
                'type' => 'exam',
                'duration_minutes' => 45,
                'passing_grade' => 75,
                'attempt_limit' => 2,
                'shuffle_questions' => true,
            ],
        );
        $this->seedQuestions($exam, $this->finalExamQuestions());

        Assignment::updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Proyek Akhir: Sistem Data Siswa'],
            [
                'created_by' => $instructor->id,
                'description' => <<<'PROJECT'
Tujuan: membangun aplikasi CRUD sederhana untuk mengelola data siswa menggunakan PHP dan PDO.

Persyaratan:
1. Buat halaman daftar siswa dengan nama, email, dan tanggal pendaftaran.
2. Implementasikan tambah, lihat, ubah, dan hapus dengan validasi server.
3. Gunakan PDO prepared statements untuk seluruh nilai input dalam query.
4. Escape output HTML dengan htmlspecialchars saat menampilkan data.
5. Simpan konfigurasi database di luar direktori publik dan jangan commit kredensial.

Langkah: rancang tabel siswa; buat koneksi PDO; implementasikan operasi CRUD satu per satu; validasi input; uji nilai kosong dan karakter khusus; dokumentasikan setup.

Tools: PHP 8.2+, MySQL, Composer bila diperlukan, dan browser lokal.

Rubrik (100 poin): CRUD dan validasi 30; prepared statements 25; escaping output 20; struktur kode 15; dokumentasi 10.

Pengumpulan: unggah ZIP berisi source PHP, skrip skema tanpa kredensial, dan README. Instruktur menilai proyek serta memberikan feedback melalui halaman pengumpulan tugas.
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
                'title' => 'Pengenalan PHP dan Instalasi',
                'short_title' => 'Pengenalan PHP',
                'slug' => 'pengenalan-php',
                'description' => 'Mengenal PHP sebagai bahasa server dan menjalankan skrip lokal.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Jelaskan peran PHP di server, jalankan skrip sederhana, dan bedakan pemrosesan server dari tampilan browser.

**Prasyarat:** HTML dasar dan lingkungan PHP 8.2+. **Estimasi:** 30 menit.

## Pengantar dan teori
PHP adalah bahasa server-side. Server mengeksekusi skrip PHP dan mengirim hasil, umumnya HTML atau JSON, ke klien. Browser tidak menerima source PHP mentah dari server yang dikonfigurasi dengan benar. Untuk pengembangan lokal, gunakan PHP CLI atau server pengembangan bawaan; lingkungan produksi memerlukan web server yang dikelola dan dikonfigurasi dengan aman.

File PHP dimulai dengan `<?php`. Fungsi `echo` menulis output. Untuk kode PHP murni, tag penutup `?>` sering tidak diperlukan agar spasi tak sengaja tidak terkirim.

```php
<?php
echo "Halo dari PHP";
```
Simpan sebagai `index.php`, lalu jalankan melalui server PHP lokal. Jangan membuka berkas PHP seolah-olah browser akan mengeksekusinya sendiri.

## Latihan, tugas, ringkasan
Jalankan skrip, ubah pesannya, dan periksa output browser atau terminal. Catat versi PHP dengan `php -v`.

Referensi: PHP Manual, "A simple tutorial".
MARKDOWN,
                'questions' => [
                    ['Di mana PHP umumnya dieksekusi?', 'Di server', 'Di CSS engine', 'Di database browser', 'PHP server-side dieksekusi oleh runtime di server.'],
                    ['Apa fungsi echo?', 'Mengirim output dari skrip', 'Membuat tabel database', 'Mendeklarasikan class', 'echo menulis satu atau lebih ekspresi ke output.'],
                    ['Tag pembuka PHP adalah?', '<?php', '<php>', '<?script', 'Skrip PHP dimulai dengan <?php.'],
                    ['Apakah browser mengeksekusi file PHP lokal tanpa server?', 'Tidak', 'Ya, seperti HTML', 'Ya, jika file berakhiran .php', 'PHP perlu diproses runtime server.'],
                    ['Perintah untuk memeriksa versi PHP CLI adalah?', 'php -v', 'php --html', 'composer version php', 'php -v menampilkan informasi versi PHP CLI.'],
                    ['Apa yang diterima browser setelah server memproses PHP?', 'Output seperti HTML atau JSON', 'Source PHP mentah yang selalu dieksekusi browser', 'File database langsung', 'Server mengirim representasi respons ke klien.'],
                    ['Kapan tag penutup PHP sering tidak diperlukan?', 'Pada file yang seluruhnya berisi PHP', 'Di tengah HTML sebelum PHP berikutnya', 'Untuk memulai PHP', 'Menghilangkan tag penutup menghindari output whitespace tak sengaja.'],
                    ['Apa tujuan server pengembangan lokal?', 'Menguji aplikasi di lingkungan lokal', 'Menggantikan deployment produksi secara otomatis', 'Membuat password hash browser', 'Server lokal membantu menjalankan dan menguji aplikasi saat pengembangan.'],
                    ['Bahasa apa yang biasa dikirim PHP sebagai hasil halaman?', 'HTML', 'Bytecode PHP mentah untuk browser', 'SQL log saja', 'PHP umumnya menghasilkan HTML untuk browser.'],
                    ['Apa yang sebaiknya dilakukan untuk kode produksi?', 'Mengonfigurasi runtime dan web server dengan aman', 'Mengandalkan file lokal tanpa server', 'Menampilkan error detail ke semua pengguna', 'Konfigurasi produksi perlu membatasi error dan mengamankan lingkungan.'],
                ],
            ],
            [
                'title' => 'Sintaks, Variabel, dan Tipe Data',
                'short_title' => 'Sintaks dan Variabel',
                'slug' => 'sintaks-variabel-tipe-php',
                'description' => 'Menulis ekspresi PHP, menggunakan variabel, dan memahami tipe nilai dasar.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Deklarasikan variabel, gunakan tipe dasar, dan interpolasikan string dengan sintaks yang benar.

**Prasyarat:** dapat menjalankan skrip PHP. **Estimasi:** 35 menit.

## Teori dan subbab
Variabel PHP diawali `$` dan peka huruf besar-kecil. Tipe umum meliputi integer, float, string, boolean, array, object, `null`, dan resource. PHP dinamis, tetapi deklarasi tipe pada parameter dan return membantu membuat kontrak fungsi lebih jelas.

String dapat memakai tanda kutip tunggal atau ganda. Interpolasi variabel dilakukan dalam string berkutip ganda, tetapi konkatenasi memakai operator titik. Gunakan nama variabel yang menjelaskan isi, bukan singkatan yang sulit dibaca.

```php
<?php
$nama = 'Dina';
$jumlahLatihan = 3;
echo "Halo, {$nama}. Latihan: " . $jumlahLatihan;
```

## Praktik dan ringkasan
Buat variabel untuk nama kursus, durasi, dan status publikasi. Cetak ringkasan dengan string yang jelas dan periksa nilai memakai `var_dump`.

Referensi: PHP Manual, "Types" dan "Variables".
MARKDOWN,
                'questions' => [
                    ['Karakter apa yang mengawali nama variabel PHP?', '$', '@', '%', 'Variabel PHP diawali tanda dolar.'],
                    ['Apakah $nama dan $Nama adalah variabel yang sama?', 'Tidak, nama variabel peka huruf besar-kecil', 'Ya, semua nama dinormalisasi', 'Hanya pada Linux', 'PHP membedakan kapitalisasi nama variabel.'],
                    ['Tipe data untuk true atau false adalah?', 'bool', 'string', 'resource', 'Boolean menyimpan true atau false.'],
                    ['Operator konkatenasi string PHP adalah?', '.', '+', '&', 'PHP memakai titik untuk menggabungkan string.'],
                    ['String yang mendukung interpolasi variabel secara langsung biasanya memakai?', 'Tanda kutip ganda', 'Backtick SQL', 'Kurung siku', 'String berkutip ganda menginterpolasi variabel.'],
                    ['Apa nilai khusus untuk variabel yang tidak memiliki nilai?', 'null', 'empty', 'void', 'null menyatakan ketiadaan nilai.'],
                    ['Fungsi untuk melihat tipe dan nilai saat debugging adalah?', 'var_dump()', 'echo_type()', 'inspect_sql()', 'var_dump menampilkan informasi terstruktur.'],
                    ['Apa contoh tipe koleksi bawaan PHP?', 'array', 'selector', 'element', 'Array menyimpan kumpulan nilai.'],
                    ['Mengapa nama variabel yang jelas bermanfaat?', 'Membuat maksud kode lebih mudah dipahami', 'Membuat PHP tidak perlu runtime', 'Menyembunyikan data dari server', 'Nama bermakna membantu membaca dan merawat kode.'],
                    ['Apa yang dapat dibantu oleh deklarasi tipe parameter?', 'Menjelaskan dan membatasi nilai input fungsi', 'Menyimpan session otomatis', 'Menghapus semua error', 'Type declaration menjadi kontrak input fungsi.'],
                ],
            ],
            [
                'title' => 'Operator dan Ekspresi',
                'short_title' => 'Operator',
                'slug' => 'operator-ekspresi-php',
                'description' => 'Menggunakan operator aritmetika, perbandingan, logika, dan assignment.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Hitung nilai, bandingkan input, dan gabungkan kondisi menggunakan operator yang tepat.

**Prasyarat:** variabel dan tipe data. **Estimasi:** 30 menit.

## Teori dan subbab
Operator aritmetika mencakup `+`, `-`, `*`, `/`, dan `%`. Perbandingan seperti `===`, `!==`, `>`, dan `<=` menghasilkan boolean. Utamakan perbandingan ketat saat membandingkan nilai yang tipenya harus sama agar konversi implisit tidak mengejutkan.

Operator logika `&&`, `||`, dan `!` menggabungkan kondisi. Assignment `=` memberi nilai, berbeda dari `==` atau `===` yang membandingkan. Gunakan tanda kurung agar ekspresi panjang mudah dibaca.

```php
$nilai = 82;
$sudahMengumpulkan = true;
$lulus = $nilai >= 70 && $sudahMengumpulkan;
```
Ekspresi lulus memerlukan kedua syarat benar.

## Latihan dan ringkasan
Buat ekspresi untuk menghitung total belanja dan menentukan kelayakan diskon. Uji batas nilai dan data yang belum tersedia.

Referensi: PHP Manual, "Operators".
MARKDOWN,
                'questions' => [
                    ['Operator assignment sederhana adalah?', '=', '===', '=>', '= memberi nilai ke variabel.'],
                    ['Operator perbandingan identik tipe dan nilai adalah?', '===', '==', '=', '=== melakukan perbandingan ketat.'],
                    ['Operator untuk perkalian adalah?', '*', 'x', '**=', 'Asterisk adalah operator perkalian.'],
                    ['Operator logika AND PHP adalah?', '&&', '||', '!', '&& mensyaratkan kedua kondisi.'],
                    ['Apa hasil umum operator perbandingan?', 'Boolean', 'PDO object', 'HTML element', 'Perbandingan menghasilkan true atau false.'],
                    ['Mengapa membedakan = dan === penting?', '= assignment sedangkan === perbandingan ketat', 'Keduanya selalu sama', '= untuk string saja', 'Operator memiliki fungsi yang berbeda.'],
                    ['Operator remainder adalah?', '%', '/', '.', '% memberikan sisa pembagian.'],
                    ['Apa kegunaan tanda kurung dalam ekspresi?', 'Memperjelas pengelompokan operasi', 'Mengenkripsi nilai', 'Memulai session', 'Kurung membantu menyatakan urutan operasi dengan jelas.'],
                    ['Operator OR logika adalah?', '||', '&&', '!==', '|| bernilai benar jika salah satu operand truthy.'],
                    ['Untuk validasi status dan nilai secara bersamaan, operator tepat adalah?', '&&', '.', '%', 'AND memastikan kedua syarat dipenuhi.'],
                ],
            ],
            [
                'title' => 'Percabangan dan Conditional',
                'short_title' => 'Percabangan',
                'slug' => 'percabangan-php',
                'description' => 'Mengontrol alur program dengan if, elseif, else, dan match.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Pilih jalur eksekusi berdasarkan kondisi dan tulis percabangan yang eksplisit.

**Prasyarat:** operator dan boolean. **Estimasi:** 30 menit.

## Teori dan subbab
`if` menjalankan blok saat kondisi benar; `elseif` memeriksa syarat alternatif; `else` menangani kondisi tersisa. Urutkan rentang nilai dari yang paling spesifik agar cabang tidak tertutup kondisi yang lebih luas.

`switch` mencocokkan nilai pada beberapa kasus. Pada PHP modern, `match` menghasilkan nilai, memakai perbandingan identik, dan tidak mengalami fall-through; pastikan versi PHP mendukungnya. Jangan mencampurkan validasi, akses database, dan output dalam satu percabangan besar.

```php
$status = match (true) {
    $nilai >= 85 => 'Sangat baik',
    $nilai >= 70 => 'Lulus',
    default => 'Perlu latihan',
};
```
match mengembalikan string sesuai kondisi pertama yang cocok.

## Latihan dan ringkasan
Buat klasifikasi nilai dengan tiga rentang. Uji angka sebelum, tepat pada, dan setelah batas.

Referensi: PHP Manual, "Control Structures".
MARKDOWN,
                'questions' => [
                    ['Apa fungsi if?', 'Menjalankan blok berdasarkan kondisi', 'Membuat koneksi database', 'Mencetak CSS', 'if mengendalikan alur berdasarkan ekspresi.'],
                    ['Apa fungsi else?', 'Menangani cabang saat kondisi sebelumnya tidak cocok', 'Menutup PHP file', 'Mengulang blok', 'else adalah fallback percabangan.'],
                    ['Apa perbedaan match dari switch yang penting?', 'match menghasilkan nilai dan menggunakan perbandingan identik', 'match selalu menjalankan semua cabang', 'match hanya tersedia di CSS', 'match adalah ekspresi dengan matching ketat.'],
                    ['Apa arti default pada match?', 'Cabang fallback jika tidak ada kondisi lain cocok', 'Nilai untuk semua variabel global', 'Pernyataan untuk membuka database', 'default menjadi fallback match.'],
                    ['Mengapa urutan kondisi rentang penting?', 'Kondisi umum lebih dulu dapat menutup kondisi khusus', 'PHP membaca baris acak', 'Kondisi tidak pernah dievaluasi', 'Cabang pertama yang cocok mencegah cabang berikutnya.'],
                    ['Apa hasil kondisi $nilai >= 70?', 'Boolean', 'Object', 'Array', 'Operator perbandingan menghasilkan boolean.'],
                    ['Kapan switch berguna?', 'Memilih cabang berdasarkan satu nilai dengan kasus tertentu', 'Mengulang query PDO', 'Membuat form', 'switch mengevaluasi satu ekspresi terhadap sejumlah case.'],
                    ['Apakah match mendukung fall-through antar kondisi?', 'Tidak', 'Ya, selalu', 'Hanya untuk integer', 'Setiap arm match menghasilkan nilai tersendiri.'],
                    ['Bagaimana menguji batas klasifikasi?', 'Uji nilai tepat di bawah, sama, dan tepat di atas batas', 'Uji satu nilai acak saja', 'Tidak perlu menguji', 'Pengujian batas menemukan kesalahan operator dan urutan.'],
                    ['Apa praktik untuk menjaga conditional tetap terawat?', 'Pisahkan tanggung jawab dan gunakan kondisi yang jelas', 'Gabungkan semua logika dalam satu baris', 'Selalu memakai nested ternary', 'Struktur kecil dan jelas lebih mudah diuji.'],
                ],
            ],
            [
                'title' => 'Perulangan',
                'short_title' => 'Perulangan',
                'slug' => 'perulangan-php',
                'description' => 'Memproses kumpulan data dengan for, while, foreach, break, dan continue.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Pilih bentuk loop yang tepat dan pastikan loop memiliki kondisi berhenti.

**Prasyarat:** array dan conditional. **Estimasi:** 30 menit.

## Teori dan subbab
`for` sesuai untuk iterasi berindeks; `while` berjalan selama kondisi benar; `foreach` membaca setiap nilai array atau iterable. `foreach ($items as $key => $value)` memberikan key dan value. `break` menghentikan loop; `continue` melewati iterasi saat ini.

Pastikan setiap loop berakhir. Saat memproses input atau hasil database yang besar, pertimbangkan pagination atau pemrosesan bertahap agar memori tidak penuh.

```php
$topik = ['HTML', 'CSS', 'PHP'];
foreach ($topik as $nomor => $nama) {
    echo ($nomor + 1) . '. ' . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
}
```
foreach memberi indeks dan nilai; escaping penting saat data masuk ke output HTML.

## Latihan dan ringkasan
Iterasikan daftar siswa dan tampilkan tiap nama dengan aman. Uji array kosong dan data yang berisi karakter khusus.

Referensi: PHP Manual, "Control Structures: Loops".
MARKDOWN,
                'questions' => [
                    ['Loop yang dirancang untuk membaca item array adalah?', 'foreach', 'if', 'switch', 'foreach mengiterasi elemen array atau iterable.'],
                    ['Apa yang diberikan foreach ($items as $key => $value)?', 'Key dan value item', 'Hanya nama class CSS', 'Database transaction', 'Bentuk ini menyediakan key dan nilai saat iterasi.'],
                    ['Perintah untuk keluar dari loop adalah?', 'break', 'continue', 'next-loop', 'break menghentikan struktur loop.'],
                    ['Apa fungsi continue?', 'Melewati sisa iterasi saat ini', 'Keluar dari skrip PHP', 'Menghapus item array', 'continue memulai iterasi berikutnya.'],
                    ['Kondisi while harus akhirnya?', 'Menjadi false agar loop berhenti', 'Selalu true', 'Berubah menjadi string', 'while berjalan selama ekspresinya truthy.'],
                    ['Loop berindeks yang umum digunakan adalah?', 'for', 'foreach saja', 'match', 'for menyediakan inisialisasi, kondisi, dan update indeks.'],
                    ['Apa risiko memproses dataset besar sekaligus?', 'Penggunaan memori berlebihan', 'CSS menjadi invalid', 'Session otomatis aman', 'Memuat seluruh data dapat menghabiskan memori.'],
                    ['Strategi untuk hasil database yang banyak adalah?', 'Pagination atau pemrosesan bertahap', 'Membuat loop tanpa akhir', 'Mencetak semua debug', 'Pemrosesan bertahap mengendalikan penggunaan sumber daya.'],
                    ['Apa risiko menampilkan nilai loop tanpa escaping?', 'XSS jika nilai berisi markup berbahaya', 'Index otomatis benar', 'File PHP berubah', 'Output dari input tidak tepercaya harus di-escape.'],
                    ['Bagaimana menangani array kosong saat foreach?', 'Loop berjalan nol kali', 'Loop selalu berjalan sekali', 'PHP otomatis membuat satu item', 'foreach tidak menjalankan tubuh loop untuk array kosong.'],
                ],
            ],
            [
                'title' => 'Function dan Array',
                'short_title' => 'Function dan Array',
                'slug' => 'function-dan-array-php',
                'description' => 'Membuat fungsi reusable dengan parameter dan return serta mengolah array.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Pisahkan logika ke fungsi kecil dan gunakan array untuk mengelola kumpulan nilai.

**Prasyarat:** variabel, operator, dan loop. **Estimasi:** 35 menit.

## Teori dan subbab
Fungsi PHP didefinisikan dengan `function`, dapat menerima parameter, dan mengembalikan hasil memakai `return`. Deklarasi tipe parameter/return membantu memperjelas kontrak. Nilai default parameter dapat digunakan untuk opsi yang memang opsional.

Array numerik memiliki indeks, sedangkan associative array menggunakan key string. Fungsi bawaan seperti `array_map`, `array_filter`, dan `count` membantu pemrosesan. Validasi input tetap dilakukan sebelum data digunakan.

```php
function hitungTotal(int $harga, int $jumlah): int
{
    return $harga * $jumlah;
}
$total = hitungTotal(12000, 3);
```
Tipe parameter dan return membuat ekspektasi fungsi terlihat.

## Latihan dan ringkasan
Buat fungsi untuk menghitung rata-rata nilai dan mengelompokkan siswa yang lulus. Uji array kosong dan nilai tidak valid.

Referensi: PHP Manual, "User-defined functions" dan "Arrays".
MARKDOWN,
                'questions' => [
                    ['Kata kunci untuk mendefinisikan fungsi PHP adalah?', 'function', 'def', 'fnc', 'Deklarasi fungsi tradisional menggunakan function.'],
                    ['Apa fungsi return?', 'Mengirim hasil kembali dan menghentikan fungsi', 'Mengulang fungsi', 'Menutup koneksi otomatis', 'return mengembalikan nilai dari fungsi.'],
                    ['Apa manfaat tipe return?', 'Menjelaskan dan membatasi jenis hasil fungsi', 'Mengubah output menjadi CSS', 'Membuat variabel global', 'Return type menjadi kontrak output.'],
                    ['Associative array menggunakan?', 'Key bernama', 'Hanya indeks integer berurutan', 'Selector element', 'Associative array memetakan key ke value.'],
                    ['Fungsi untuk menghitung jumlah item array adalah?', 'count()', 'size_html()', 'array_total_keys()', 'count menghitung item array.'],
                    ['Apa fungsi array_filter?', 'Memilih item yang memenuhi callback', 'Menggabungkan HTML', 'Menghapus semua key', 'array_filter mengembalikan item yang lolos kondisi.'],
                    ['Apa fungsi array_map?', 'Menerapkan callback ke item dan membentuk hasil', 'Memulai session', 'Membuka file', 'array_map memetakan callback ke tiap elemen.'],
                    ['Parameter fungsi adalah?', 'Variabel input dalam definisi fungsi', 'Nilai CSS', 'Hasil query langsung', 'Parameter dideklarasikan pada signature.'],
                    ['Apa risiko mengandalkan nilai input tanpa validasi?', 'Data tidak valid dapat merusak logika atau keamanan', 'PHP otomatis memperbaiki semuanya', 'Output selalu aman', 'Input eksternal harus divalidasi sebelum digunakan.'],
                    ['Apa praktik fungsi yang mudah diuji?', 'Tanggung jawab spesifik dengan input dan output jelas', 'Mengakses banyak global tersembunyi', 'Mencampur semua request dan database', 'Fungsi terfokus lebih mudah diuji dan dipakai ulang.'],
                ],
            ],
            [
                'title' => 'Form Processing',
                'short_title' => 'Form Processing',
                'slug' => 'form-processing-php',
                'description' => 'Menerima input GET dan POST dengan validasi, normalisasi, dan output escaping.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Proses input formulir secara aman dengan memeriksa metode request, memvalidasi nilai, dan meng-escape output.

**Prasyarat:** form HTML, conditional, dan function. **Estimasi:** 35 menit.

## Teori dan subbab
Form dapat mengirim data melalui GET atau POST. GET cocok untuk pencarian yang aman dan dapat dibagikan; POST biasanya digunakan untuk perubahan state. PHP menyediakan `$_GET` dan `$_POST`, tetapi nilainya berasal dari pengguna dan tidak boleh dipercaya.

Periksa keberadaan key, trim string, validasi format dan batas panjang, lalu gunakan allowlist sesuai kebutuhan. Saat menampilkan kembali teks ke HTML, gunakan `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`. Dalam Laravel, gunakan request validation dan Blade escaping daripada mengakses superglobal secara langsung.

```php
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
if ($email === false || $email === null) {
    http_response_code(422);
}
```
Validasi memeriksa data; escaping output adalah lapisan perlindungan yang berbeda.

## Latihan dan ringkasan
Buat form kontak, tolak email tidak valid, dan tampilkan nilai yang diterima dengan escaping. Uji input berisi tag HTML.

Referensi: PHP Manual, "Variables from external sources"; OWASP, "Input Validation Cheat Sheet".
MARKDOWN,
                'questions' => [
                    ['Data GET PHP tersedia melalui?', '$_GET', '$_PUT', '$GET', 'Superglobal $_GET berisi query parameters.'],
                    ['Data POST PHP tersedia melalui?', '$_POST', '$_BODY_ALWAYS', '$POST', 'Superglobal $_POST berisi data form POST yang sesuai.'],
                    ['Apakah input pengguna boleh dipercaya?', 'Tidak', 'Ya, jika datang dari form', 'Ya, jika memakai POST', 'Semua input eksternal perlu validasi.'],
                    ['Fungsi untuk memvalidasi format email dasar adalah?', 'filter_var atau filter_input dengan FILTER_VALIDATE_EMAIL', 'htmlspecialchars', 'session_start', 'Filter email memeriksa bentuk dasar alamat.'],
                    ['Apa fungsi htmlspecialchars saat output HTML?', 'Meng-escape karakter khusus agar tidak ditafsirkan sebagai markup', 'Memvalidasi alamat email', 'Mengenkripsi password', 'Escaping mencegah karakter menjadi markup aktif.'],
                    ['GET paling sesuai untuk?', 'Pencarian atau filter yang tidak mengubah state', 'Mengirim password lewat URL', 'Menghapus akun tanpa konfirmasi', 'GET merepresentasikan permintaan baca yang dapat dibagikan.'],
                    ['Mengapa POST tidak otomatis membuat input aman?', 'Nilai tetap dapat dimanipulasi dan perlu divalidasi', 'POST mengenkripsi semua payload', 'PHP menolak karakter khusus otomatis', 'Metode HTTP bukan mekanisme validasi atau encoding.'],
                    ['Apa yang dilakukan trim pada input teks?', 'Menghapus whitespace di awal dan akhir string', 'Menghapus semua validasi', 'Mengubah teks menjadi query', 'trim membersihkan spasi di kedua ujung.'],
                    ['Apa arti allowlist saat memvalidasi input?', 'Menerima hanya format atau nilai yang diizinkan', 'Menerima semua nilai kecuali kosong', 'Menyimpan password sebagai plaintext', 'Allowlist menentukan himpunan input yang diterima.'],
                    ['Apa perbedaan validasi dan escaping?', 'Validasi memeriksa kesesuaian data; escaping mengamankan konteks output', 'Keduanya selalu hal yang sama', 'Escaping memvalidasi database', 'Keduanya melindungi tahap yang berbeda.'],
                ],
            ],
            [
                'title' => 'Session dan Cookie',
                'short_title' => 'Session dan Cookie',
                'slug' => 'session-dan-cookie-php',
                'description' => 'Mengelola state pengguna dengan session dan memahami keamanan cookie.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Memulai session, menyimpan state sisi server, dan mengatur cookie dengan atribut keamanan.

**Prasyarat:** request HTTP dan form. **Estimasi:** 30 menit.

## Teori dan subbab
HTTP pada dasarnya stateless. Session menyimpan state di server, sedangkan browser umumnya membawa identifier session melalui cookie. Panggil `session_start()` sebelum output. Simpan data minimal dan jangan menyimpan password plaintext atau secret yang tidak perlu.

Cookie dapat diatur dengan `Secure` pada HTTPS, `HttpOnly` agar tidak dibaca JavaScript, dan `SameSite` untuk membatasi pengiriman lintas situs. Regenerasi session ID setelah autentikasi untuk mengurangi session fixation. Framework seperti Laravel menyediakan middleware session dan CSRF yang lebih siap pakai.

```php
session_start();
$_SESSION['user_id'] = $userId;
```
Identifier disimpan pada cookie, sedangkan data session berada pada penyimpanan server sesuai konfigurasi.

## Latihan dan ringkasan
Buat counter session lokal, lalu hapus session saat logout. Periksa atribut cookie dan jangan menaruh data sensitif dalam cookie biasa.

Referensi: PHP Manual, "Sessions"; OWASP, "Session Management Cheat Sheet".
MARKDOWN,
                'questions' => [
                    ['Di mana data session umumnya disimpan?', 'Di sisi server', 'Selalu di CSS', 'Dalam URL publik', 'Session menyimpan data di server dan mengidentifikasinya lewat cookie/session id.'],
                    ['Fungsi untuk memulai atau melanjutkan session PHP adalah?', 'session_start()', 'session_open_html()', 'cookie_start()', 'session_start menginisialisasi session.'],
                    ['Apa fungsi atribut cookie HttpOnly?', 'Mencegah JavaScript membaca cookie melalui document.cookie', 'Mengenkripsi database', 'Membatasi panjang URL', 'HttpOnly mengurangi akses cookie dari script klien.'],
                    ['Apa fungsi atribut Secure?', 'Mengirim cookie hanya melalui koneksi HTTPS', 'Membuat cookie tidak kedaluwarsa', 'Menghapus CSRF', 'Secure membatasi pengiriman cookie ke koneksi aman HTTPS.'],
                    ['Apa tujuan SameSite?', 'Mengendalikan pengiriman cookie pada konteks lintas situs', 'Membuat cookie tersimpan di database', 'Mempercepat PHP', 'SameSite membantu membatasi beberapa pengiriman lintas situs.'],
                    ['Kapan session ID sebaiknya diregenerasi?', 'Setelah autentikasi atau perubahan privilege', 'Sebelum setiap echo', 'Tidak pernah', 'Regenerasi mengurangi risiko session fixation.'],
                    ['Apa yang tidak boleh disimpan sebagai nilai session?', 'Password plaintext', 'User ID yang diperlukan', 'Preferensi non-sensitif', 'Password harus di-hash, bukan disimpan plaintext.'],
                    ['Mengapa session_start harus terjadi sebelum output?', 'Header session/cookie harus dikirim sebelum body output', 'Session hanya aktif di CSS', 'PHP tidak mendukung output', 'Header HTTP tidak dapat diubah setelah body dikirim.'],
                    ['Apa arti stateless pada HTTP?', 'Setiap request tidak otomatis membawa state aplikasi sebelumnya', 'HTTP selalu mengenkripsi', 'HTTP hanya mengirim gambar', 'Aplikasi perlu mekanisme untuk mengaitkan state antarrekuest.'],
                    ['Apa pilihan yang lebih aman untuk aplikasi Laravel?', 'Gunakan fasilitas session dan middleware Laravel', 'Membangun session global tanpa validasi', 'Simpan token rahasia di HTML', 'Framework menyediakan mekanisme session teruji dan konfigurabel.'],
                ],
            ],
            [
                'title' => 'OOP PHP',
                'short_title' => 'OOP PHP',
                'slug' => 'oop-php',
                'description' => 'Mengenal class, object, property, method, visibility, dan constructor.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Buat class sederhana dan gunakan object untuk mengelompokkan data serta perilaku.

**Prasyarat:** function, array, dan tipe data. **Estimasi:** 35 menit.

## Teori dan subbab
Class adalah definisi; object adalah instance. Property menyimpan state dan method menyediakan perilaku. Constructor `__construct` menyiapkan object saat dibuat. Visibility `public`, `protected`, dan `private` mengatur akses dan enkapsulasi.

Type declarations dan return types membantu mendokumentasikan kontrak. Jangan membuat class hanya untuk membungkus fungsi tanpa tanggung jawab; gunakan abstraksi saat domain atau kebutuhan benar-benar memerlukan object.

```php
class Kursus
{
    public function __construct(
        private string $judul,
    ) {}

    public function judul(): string
    {
        return $this->judul;
    }
}
```
Property private hanya diakses melalui method; constructor property promotion membuat definisi lebih ringkas.

## Latihan dan ringkasan
Buat class `Siswa` dengan ID dan nama private serta method pembaca. Uji beberapa instance dengan data berbeda.

Referensi: PHP Manual, "Classes and Objects".
MARKDOWN,
                'questions' => [
                    ['Apa yang dijelaskan oleh class?', 'Cetak biru untuk membuat object', 'Hanya satu nilai boolean', 'Nama database', 'Class mendefinisikan struktur dan perilaku object.'],
                    ['Apa yang disebut object?', 'Instance dari class', 'File CSS', 'Parameter HTTP saja', 'Object dibuat dari definisi class.'],
                    ['Apa fungsi constructor?', 'Menyiapkan object saat dibuat', 'Menghapus tabel', 'Menangani setiap request otomatis', '__construct dijalankan ketika object dibuat.'],
                    ['Visibility private berarti?', 'Akses dibatasi pada class yang mendefinisikan', 'Selalu tersedia secara publik', 'Hanya dapat diakses dari CSS', 'private membatasi akses dari luar class.'],
                    ['Apa fungsi encapsulation?', 'Mengendalikan akses pada state dan implementasi object', 'Membuat semua property global', 'Menghapus tipe data', 'Enkapsulasi mengatur batas akses dan tanggung jawab.'],
                    ['Operator untuk mengakses member object PHP adalah?', '->', ':::', '=>', 'Operator -> mengakses property atau method object.'],
                    ['Apa manfaat type declaration?', 'Membuat kontrak input/output lebih jelas', 'Mengenkripsi source', 'Mengganti database', 'Tipe mendokumentasikan dan membatasi nilai tertentu.'],
                    ['Kapan membuat class baru layak dipertimbangkan?', 'Saat ada konsep dan tanggung jawab object yang jelas', 'Untuk setiap baris kode', 'Untuk mengganti semua function', 'Abstraksi sebaiknya merepresentasikan tanggung jawab domain.'],
                    ['Constructor property promotion tersedia pada?', 'Versi PHP modern yang mendukung fitur tersebut', 'Semua bahasa pemrograman', 'CSS 5', 'Fitur ini tersedia pada versi PHP modern, bukan sintaks universal.'],
                    ['Apa perbedaan property dan method?', 'Property menyimpan state; method menjalankan perilaku', 'Keduanya selalu file berbeda', 'Method hanya untuk database', 'Object mengelompokkan data dan operasi.'],
                ],
            ],
            [
                'title' => 'PDO dan Database',
                'short_title' => 'PDO dan Database',
                'slug' => 'pdo-dan-database-php',
                'description' => 'Menghubungkan PHP ke database dengan PDO, prepared statement, dan error handling.',
                'duration' => 40,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Buat koneksi PDO, jalankan prepared statement, dan hindari SQL injection.

**Prasyarat:** PHP dasar, SQL dasar, dan konfigurasi MySQL lokal. **Estimasi:** 40 menit.

## Teori dan subbab
PDO menyediakan antarmuka konsisten untuk beberapa driver database. Buat koneksi menggunakan konfigurasi dari environment, bukan kredensial yang ditulis di source control. Atur mode error exception dan encoding charset.

Gunakan prepared statement untuk seluruh nilai yang berasal dari input. Parameter binding memisahkan data dari sintaks SQL; placeholder tidak dapat digunakan untuk nama tabel atau kolom, sehingga identifier dinamis harus dipilih dari allowlist. Tangani exception di batas aplikasi tanpa mengirim detail database kepada pengguna.

```php
$statement = $pdo->prepare('SELECT id, nama FROM siswa WHERE email = :email');
$statement->execute(['email' => $email]);
$siswa = $statement->fetch();
```
Nilai email dikirim terpisah dari query sehingga tidak diperlakukan sebagai SQL.

## Latihan dan ringkasan
Buat operasi pencarian siswa memakai placeholder bernama. Uji apostrof dan string manipulatif sebagai data biasa.

Referensi: PHP Manual, "PDO"; OWASP, "SQL Injection Prevention Cheat Sheet".
MARKDOWN,
                'questions' => [
                    ['Apa kepanjangan PDO dalam PHP?', 'PHP Data Objects', 'Public Database Output', 'Program Data Operator', 'PDO adalah PHP Data Objects.'],
                    ['Apa tujuan prepared statement?', 'Memisahkan nilai data dari sintaks SQL', 'Mencetak query ke browser', 'Mengganti validasi form', 'Parameter binding membantu mencegah input menjadi sintaks SQL.'],
                    ['Kredensial database sebaiknya disimpan?', 'Di konfigurasi rahasia/environment di luar source control', 'Di file JavaScript publik', 'Di komentar Git', 'Rahasia harus dikelola di konfigurasi server yang terlindungi.'],
                    ['Placeholder PDO dapat digunakan untuk nama tabel?', 'Tidak, identifier perlu dipilih dari allowlist', 'Ya, placeholder mengganti semua token SQL', 'Ya, otomatis memvalidasi kolom', 'Parameter binding ditujukan untuk nilai, bukan identifier SQL.'],
                    ['Apa risiko konkatenasi input langsung ke query SQL?', 'SQL injection', 'XSS otomatis', 'Session fixation saja', 'Input dapat mengubah struktur query.'],
                    ['Apa manfaat mode error PDO exception?', 'Kesalahan dapat ditangani melalui mekanisme exception', 'Semua query otomatis sukses', 'Database tidak perlu autentikasi', 'Exception mode memberi sinyal kegagalan yang dapat ditangani.'],
                    ['Apakah prepared statement menggantikan authorization?', 'Tidak', 'Ya', 'Hanya untuk SELECT', 'Prepared statement membantu injeksi, bukan pemeriksaan hak akses.'],
                    ['Apa yang sebaiknya dilakukan saat error database terjadi?', 'Catat secara aman dan jangan tampilkan detail sensitif ke pengguna', 'Cetak password koneksi', 'Abaikan tanpa log', 'Pesan internal dapat memuat detail yang tidak boleh dipublikasikan.'],
                    ['Apa kegunaan charset utf8mb4 pada koneksi MySQL?', 'Mendukung rentang karakter Unicode yang luas', 'Menghapus semua karakter', 'Mengubah query menjadi JSON', 'utf8mb4 mendukung karakter Unicode secara luas.'],
                    ['Bagaimana menguji parameterisasi query?', 'Kirim karakter khusus sebagai input dan pastikan diperlakukan sebagai data', 'Hanya jalankan query tanpa parameter', 'Matikan error reporting', 'Input uji harus tidak mengubah struktur statement.'],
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
            ['PHP umumnya dieksekusi di?', 'Server', 'Stylesheet', 'Browser tanpa runtime', 'PHP adalah bahasa server-side.'],
            ['Tag pembuka PHP adalah?', '<?php', '<php>', '<?js', 'Skrip PHP dimulai dengan <?php.'],
            ['Karakter awal variabel PHP adalah?', '$', '#', '@', 'Variabel PHP memakai tanda dolar.'],
            ['Operator konkatenasi string PHP adalah?', '.', '+', '&', 'Titik menggabungkan string.'],
            ['Operator perbandingan ketat adalah?', '===', '==', '=', '=== membandingkan tipe dan nilai.'],
            ['Apa tugas else?', 'Menangani cabang ketika kondisi sebelumnya tidak cocok', 'Membuat variabel', 'Memulai database', 'else menjadi cabang fallback.'],
            ['Loop yang cocok untuk membaca array adalah?', 'foreach', 'switch', 'if', 'foreach mengiterasi array/iterable.'],
            ['Apa hasil foreach pada array kosong?', 'Tubuh loop tidak dijalankan', 'Satu iterasi otomatis', 'Error sintaks selalu', 'Tidak ada elemen sehingga loop berjalan nol kali.'],
            ['Kata kunci untuk mendefinisikan fungsi?', 'function', 'def', 'method', 'PHP memakai function untuk deklarasi fungsi.'],
            ['Apa tugas return?', 'Mengirim hasil dari fungsi', 'Membuat cookie', 'Menghapus parameter', 'return memberikan nilai pemanggil.'],
            ['Data GET tersedia pada?', '$_GET', '$_POST', '$_SESSION_ONLY', '$_GET memuat query parameters.'],
            ['Apa yang perlu dilakukan terhadap input pengguna?', 'Validasi sebelum digunakan', 'Percaya jika berasal dari form', 'Langsung masukkan ke query', 'Input selalu dapat dimanipulasi oleh klien.'],
            ['Fungsi untuk escaping output HTML adalah?', 'htmlspecialchars()', 'filter_input() saja', 'session_start()', 'htmlspecialchars meng-escape karakter HTML khusus.'],
            ['Data session umumnya disimpan di?', 'Server', 'URL saja', 'CSS', 'Session state disimpan server-side.'],
            ['Atribut cookie untuk mencegah akses JavaScript adalah?', 'HttpOnly', 'Public', 'OpenRead', 'HttpOnly membatasi akses JavaScript.'],
            ['Instance dari class disebut?', 'Object', 'Statement', 'Selector', 'Object dibuat dari class.'],
            ['Visibility yang membatasi property ke class sendiri adalah?', 'private', 'public', 'external', 'private membatasi akses dari luar.'],
            ['PDO prepared statement membantu mencegah?', 'SQL injection', 'Semua bug logika', 'Kebutuhan authorization', 'Parameterisasi mencegah nilai menjadi sintaks SQL.'],
            ['Placeholder PDO cocok untuk?', 'Nilai data', 'Nama tabel dinamis tanpa allowlist', 'Nama file PHP', 'Placeholder mengikat nilai query.'],
            ['Kredensial database sebaiknya tidak ditaruh di?', 'Repository source control publik', 'Konfigurasi environment rahasia', 'Secret manager', 'Kredensial tidak boleh dipublikasikan dalam source.'],
        ];
    }
}
