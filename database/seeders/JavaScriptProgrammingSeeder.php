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

class JavaScriptProgrammingSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'javascript-programming')->first();
        $instructor = User::whereHas('role', fn ($query) => $query->where('name', 'instruktur'))
            ->orderBy('id')
            ->first();

        if (! $category || ! $instructor) {
            throw new RuntimeException('Jalankan seeder role dan kategori sebelum kurikulum JavaScript.');
        }

        $chapters = $this->chapters();
        $course = Course::updateOrCreate(
            ['slug' => 'javascript-programming-dari-nol'],
            [
                'category_id' => $category->id,
                'instructor_id' => $instructor->id,
                'title' => 'JavaScript Programming dari Nol',
                'description' => 'Belajar JavaScript dari variabel dan kontrol alur hingga DOM, event, dan Fetch API.',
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
            ['course_id' => $course->id, 'title' => 'Ujian Akhir JavaScript Programming'],
            [
                'description' => 'Ujian komprehensif JavaScript dari tipe data hingga browser API.',
                'type' => 'exam',
                'duration_minutes' => 45,
                'passing_grade' => 75,
                'attempt_limit' => 2,
                'shuffle_questions' => true,
            ],
        );
        $this->seedQuestions($exam, $this->finalExamQuestions());

        Assignment::updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Proyek Akhir: To-do List Interaktif'],
            [
                'created_by' => $instructor->id,
                'description' => <<<'PROJECT'
Tujuan: membuat aplikasi daftar tugas yang dapat digunakan tanpa memuat ulang halaman.

Persyaratan:
1. Tambahkan tugas melalui formulir dengan label dan validasi input kosong.
2. Tampilkan daftar tugas dan tandai tugas yang selesai.
3. Sediakan aksi menghapus tugas dengan tombol yang memiliki nama jelas.
4. Simpan daftar ke localStorage dan pulihkan saat halaman dibuka kembali.
5. Pisahkan fungsi untuk membaca input, memperbarui data, menyimpan, dan merender tampilan.

Langkah: buat struktur HTML; siapkan state array; implementasikan fungsi tambah, selesai, dan hapus; sinkronkan localStorage; uji kasus input kosong dan daftar kosong; dokumentasikan penggunaan.

Tools: HTML, CSS, JavaScript modern, dan browser DevTools.

Rubrik (100 poin): fungsi inti 35; manipulasi DOM aman 20; persistensi 15; aksesibilitas 15; struktur kode dan dokumentasi 15.

Pengumpulan: unggah ZIP berisi HTML, CSS, JavaScript, dan README. Instruktur menilai proyek serta memberikan feedback melalui halaman pengumpulan tugas.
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
                'title' => 'Pengenalan JavaScript',
                'short_title' => 'Pengenalan JavaScript',
                'slug' => 'pengenalan-javascript',
                'description' => 'Mengenal peran JavaScript di browser dan menjalankan skrip sederhana.',
                'duration' => 25,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Jelaskan kegunaan JavaScript di web, jalankan skrip pada browser, dan gunakan console untuk memeriksa hasil.

**Prasyarat:** HTML dasar dan browser modern. **Estimasi:** 25 menit.

## Pengantar dan teori
JavaScript adalah bahasa pemrograman yang dapat berjalan di browser maupun lingkungan lain seperti Node.js. Di browser, JavaScript dapat merespons interaksi, memperbarui DOM, memvalidasi formulir, dan meminta data melalui API. HTML tetap menyediakan struktur; CSS mengatur tampilan; JavaScript menambahkan perilaku.

Skrip eksternal dapat dimuat dengan elemen `script`. Atribut `defer` meminta browser mengunduh skrip sambil mem-parsing HTML lalu menjalankannya setelah dokumen selesai diparse. Console DevTools membantu melihat hasil dan kesalahan.

```html
<script src="app.js" defer></script>
```
```js
console.log("Halo, JavaScript!");
```

## Latihan, tugas, ringkasan
Buat `app.js`, muat dengan `defer`, tampilkan pesan di console, lalu ubah pesan dan periksa kembali.

Referensi: MDN Web Docs, "What is JavaScript?".
MARKDOWN,
                'questions' => [
                    ['Apa peran umum JavaScript pada halaman web?', 'Menambahkan perilaku dan interaksi', 'Menggantikan protokol HTTP', 'Menyimpan semua data permanen di HTML', 'JavaScript sering menangani interaksi dan perubahan dinamis.'],
                    ['Apa fungsi HTML dibanding JavaScript?', 'HTML menyediakan struktur konten', 'HTML menjalankan semua event', 'HTML mengelola koneksi database', 'HTML menyatakan struktur dokumen.'],
                    ['Apa fungsi console.log()?', 'Menulis nilai ke console untuk inspeksi', 'Menghapus elemen DOM', 'Mengirim form ke server', 'console.log membantu debugging dan pemeriksaan nilai.'],
                    ['Di mana pengguna dapat melihat console browser?', 'DevTools', 'File Explorer', 'Panel printer', 'Console tersedia di Developer Tools browser.'],
                    ['Apa fungsi atribut defer pada script eksternal?', 'Menunda eksekusi hingga dokumen selesai diparse', 'Menghapus skrip dari halaman', 'Menjalankan skrip sebelum parsing HTML', 'defer mencegah skrip memblokir parsing dan menjalankan setelah parsing selesai.'],
                    ['JavaScript hanya dapat berjalan di browser?', 'Tidak, juga berjalan di lingkungan seperti Node.js', 'Ya, selalu', 'Ya, kecuali pada perangkat mobile', 'JavaScript memiliki runtime di luar browser, termasuk Node.js.'],
                    ['Bagaimana menghubungkan berkas JavaScript eksternal?', 'script dengan atribut src', 'link rel="stylesheet"', 'img dengan href', 'Elemen script src memuat berkas JavaScript.'],
                    ['Apa cara yang tepat menangani kesalahan saat belajar?', 'Periksa pesan error dan baris terkait di console', 'Abaikan semua pesan', 'Hapus file HTML', 'Console memberi petunjuk nama error dan lokasi.'],
                    ['Apa yang dimaksud DOM dalam penggunaan JavaScript?', 'Model dokumen yang dapat dibaca dan dimanipulasi skrip', 'Format kompresi gambar', 'Nama package manager', 'DOM merepresentasikan struktur dokumen sebagai objek.'],
                    ['Apa kebiasaan dasar yang baik saat mulai menulis kode?', 'Uji perubahan kecil dan amati hasilnya', 'Menulis seluruh aplikasi tanpa menjalankan', 'Menonaktifkan console', 'Iterasi kecil membantu menemukan sumber kesalahan.'],
                ],
            ],
            [
                'title' => 'Variabel dan Tipe Data',
                'short_title' => 'Variabel dan Tipe Data',
                'slug' => 'variabel-dan-tipe-data-javascript',
                'description' => 'Menyimpan nilai dengan const dan let serta mengenali tipe data primitif.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Deklarasikan binding dengan `const` dan `let`, pilih nama bermakna, serta kenali tipe nilai dasar JavaScript.

**Prasyarat:** dapat menjalankan skrip JavaScript. **Estimasi:** 35 menit.

## Teori dan subbab
Gunakan `const` sebagai default untuk binding yang tidak akan ditetapkan ulang. Gunakan `let` saat nilai binding memang perlu berubah. Hindari `var` pada kode baru karena aturan scope-nya berbeda dan dapat memicu perilaku membingungkan.

JavaScript memiliki tipe seperti string, number, boolean, `undefined`, `null`, symbol, dan bigint. Array dan object adalah struktur data referensi. `const` mencegah binding diarahkan ke nilai lain, tetapi tidak membuat isi object/array otomatis immutable.

```js
const nama = "Ayu";
let jumlahLatihan = 0;
jumlahLatihan += 1;
console.log(`${nama} menyelesaikan ${jumlahLatihan} latihan`);
```
String template memakai backtick; `let` digunakan karena jumlah akan berubah.

## Praktik dan ringkasan
Buat variabel untuk nama kursus, status selesai, dan jumlah menit. Periksa nilainya dengan `typeof`, lalu jelaskan kapan memakai const dan let.

Referensi: MDN Web Docs, "JavaScript data types and data structures".
MARKDOWN,
                'questions' => [
                    ['Deklarasi yang dianjurkan untuk nilai yang tidak ditetapkan ulang adalah?', 'const', 'var', 'mutable', 'const mencegah reassignment binding.'],
                    ['Kapan let sesuai digunakan?', 'Saat binding perlu ditetapkan ulang', 'Untuk seluruh nilai tanpa pengecualian', 'Hanya untuk string', 'let digunakan ketika variabel memang perlu berubah.'],
                    ['Tipe hasil dari typeof "halo" adalah?', 'string', 'text', 'char', 'Nilai teks JavaScript bertipe string.'],
                    ['Apa hasil typeof true?', 'boolean', 'truthy', 'number', 'true adalah nilai boolean.'],
                    ['Apakah const object membuat semua propertinya immutable?', 'Tidak', 'Ya, semua property otomatis terkunci', 'Ya, jika berisi angka', 'const membatasi reassignment binding, bukan mutasi isi object.'],
                    ['Nilai khusus untuk ketiadaan yang disengaja sering direpresentasikan sebagai?', 'null', 'undefined saja', 'NaN', 'null sering digunakan untuk menyatakan ketiadaan secara eksplisit.'],
                    ['Apa arti undefined pada variabel?', 'Belum diberi nilai atau nilai belum tersedia', 'Selalu berarti nol', 'Selalu string kosong', 'undefined menunjukkan nilai tidak tersedia/terdefinisi.'],
                    ['Apa fungsi string template dengan backtick?', 'Menyisipkan ekspresi dengan ${...}', 'Membuat komentar blok', 'Mendeklarasikan class', 'Template literal mendukung interpolasi ekspresi.'],
                    ['Apa masalah utama var dibanding let/const pada kode baru?', 'Scope dan hoisting-nya dapat membingungkan', 'Tidak dapat menyimpan angka', 'Tidak berjalan di browser', 'var memiliki function scope dan perilaku hoisting berbeda.'],
                    ['Tipe data untuk angka biasa seperti 42 adalah?', 'number', 'integer-only', 'numeric-string', 'JavaScript menggunakan tipe number untuk angka biasa.'],
                ],
            ],
            [
                'title' => 'Operator dan Ekspresi',
                'short_title' => 'Operator',
                'slug' => 'operator-javascript',
                'description' => 'Menggunakan operator aritmetika, perbandingan ketat, logika, dan nullish coalescing.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Gunakan operator untuk menghitung, membandingkan, dan menggabungkan kondisi secara eksplisit.

**Prasyarat:** variabel dan tipe data. **Estimasi:** 30 menit.

## Teori dan subbab
Operator aritmetika mencakup `+`, `-`, `*`, `/`, dan `%`. Operator perbandingan menghasilkan boolean. Utamakan `===` dan `!==` agar nilai sekaligus tipe dibandingkan tanpa coercion implisit. Operator logika `&&`, `||`, dan `!` membantu membentuk kondisi.

`??` memilih nilai default hanya ketika operand kiri `null` atau `undefined`, berbeda dari `||` yang juga menganggap `0`, string kosong, dan `false` sebagai falsy. Gunakan tanda kurung saat ekspresi kompleks agar urutan evaluasi jelas.

```js
const namaTampilan = namaInput ?? "Tamu";
const lulus = nilai >= 70 && sudahMengumpulkan;
```
Nullish coalescing mempertahankan string kosong jika memang nilai yang diberikan; `&&` mensyaratkan dua kondisi benar.

## Latihan dan ringkasan
Buat ekspresi untuk menghitung harga setelah diskon serta menentukan apakah siswa memenuhi dua syarat kelulusan.

Referensi: MDN Web Docs, "Expressions and operators".
MARKDOWN,
                'questions' => [
                    ['Operator equality ketat adalah?', '===', '==', '=', '=== membandingkan nilai dan tipe tanpa coercion longgar.'],
                    ['Apa hasil umum ekspresi perbandingan seperti 5 > 3?', 'boolean', 'string', 'object', 'Operator perbandingan menghasilkan true atau false.'],
                    ['Operator sisa pembagian adalah?', '%', '/', '**', '% menghasilkan remainder.'],
                    ['Operator && mengembalikan true ketika?', 'Kedua kondisi truthy', 'Salah satu kondisi saja falsy', 'Tidak ada operand', 'AND logis mensyaratkan kedua operand truthy.'],
                    ['Apa perbedaan penting ?? dari ||?', '?? hanya memakai default untuk null atau undefined', '?? selalu mengubah angka menjadi string', '|| hanya bekerja pada object', 'Nullish coalescing mempertahankan 0, false, dan string kosong.'],
                    ['Operator unary untuk negasi logis adalah?', '!', '~=', 'not()', '! membalik nilai truthiness.'],
                    ['Apa kegunaan tanda kurung pada ekspresi kompleks?', 'Memperjelas pengelompokan dan urutan evaluasi', 'Mengubah semua nilai menjadi string', 'Membuat variabel global', 'Tanda kurung membantu menyatakan urutan operasi dengan jelas.'],
                    ['Operator perkalian adalah?', '*', 'x', 'multiply', 'Asterisk adalah operator perkalian JavaScript.'],
                    ['Mengapa == dapat menghasilkan hasil mengejutkan?', 'Karena melakukan coercion tipe', 'Karena tidak mengembalikan boolean', 'Karena hanya bekerja pada string', 'Equality longgar mengonversi tipe pada kondisi tertentu.'],
                    ['Ekspresi nilai >= 70 && tugasSelesai memeriksa?', 'Nilai cukup dan tugas selesai sekaligus', 'Nilai cukup atau tugas selesai', 'Tugas belum pernah dibuat', 'AND memerlukan kedua syarat bernilai truthy.'],
                ],
            ],
            [
                'title' => 'Conditional dan Percabangan',
                'short_title' => 'Conditional',
                'slug' => 'conditional-javascript',
                'description' => 'Memilih alur program dengan if, else if, switch, dan operator ternary secara terbaca.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Pilih cabang program berdasarkan kondisi boolean dan hindari conditional yang sulit dibaca.

**Prasyarat:** operator dan boolean. **Estimasi:** 30 menit.

## Teori dan subbab
`if` menjalankan blok saat kondisi truthy; `else if` memeriksa kondisi alternatif; `else` menangani keadaan tersisa. Urutan kondisi penting: letakkan kasus lebih spesifik sebelum kasus yang lebih umum. `switch` cocok ketika satu nilai dibandingkan dengan beberapa kasus eksplisit; jangan lupa `break` bila tidak ingin fall-through.

Operator ternary cocok untuk pemilihan nilai sederhana, bukan pengganti blok bercabang panjang. Gunakan perbandingan ketat dan validasi input sebelum mengambil keputusan.

```js
if (nilai >= 70) {
  console.log("Lulus");
} else {
  console.log("Perlu latihan lagi");
}
```

## Praktik dan ringkasan
Buat program yang mengelompokkan nilai menjadi lulus, remedial, atau belum mengikuti ujian. Uji batas angka tepat di setiap ambang.

Referensi: MDN Web Docs, "Making decisions in your code".
MARKDOWN,
                'questions' => [
                    ['Blok if dijalankan ketika kondisinya?', 'Truthy', 'Selalu null', 'Selalu string', 'if menjalankan blok ketika kondisi truthy.'],
                    ['Apa tujuan else?', 'Menangani keadaan ketika kondisi sebelumnya tidak terpenuhi', 'Mengulang kondisi tanpa batas', 'Mendeklarasikan fungsi', 'else adalah cabang default dari if.'],
                    ['Urutan yang baik untuk kondisi bertingkat adalah?', 'Kasus paling spesifik lebih dahulu', 'Kasus umum dahulu tanpa pengecualian', 'Urutan acak', 'Kondisi umum lebih awal dapat membuat kasus khusus tak terjangkau.'],
                    ['Kapan switch dapat sesuai?', 'Mencocokkan satu nilai dengan beberapa kasus eksplisit', 'Membuat loop array', 'Mengubah CSS', 'switch menyatakan pilihan berdasarkan nilai yang dicocokkan.'],
                    ['Apa fungsi break pada case switch?', 'Menghentikan eksekusi agar tidak fall-through ke case berikutnya', 'Mengulang switch', 'Menghapus case', 'break keluar dari switch.'],
                    ['Operator ternary sebaiknya dipakai untuk?', 'Pemilihan nilai sederhana', 'Semua alur kompleks dan bersarang', 'Menangani semua exception', 'Ternary ringkas untuk ekspresi pilihan sederhana.'],
                    ['Apa nilai hasil perbandingan nilai === 70?', 'Boolean', 'Array', 'Function', 'Operator perbandingan menghasilkan nilai boolean.'],
                    ['Bagaimana menguji batas kelulusan 70 secara tepat?', 'Uji nilai 69, 70, dan 71', 'Uji hanya nilai 100', 'Tidak perlu menguji batas', 'Nilai di sekitar ambang menguji operator dan aturan batas.'],
                    ['Apa yang dapat terjadi bila case switch tidak memakai break?', 'Eksekusi berlanjut ke case berikutnya', 'Switch berubah menjadi if', 'Browser menghapus skrip', 'Switch dapat fall-through ke statement selanjutnya.'],
                    ['Conditional sebaiknya ditulis dengan fokus pada?', 'Keterbacaan dan kondisi yang jelas', 'Jumlah karakter sesingkat mungkin', 'Penggunaan ternary bersarang', 'Kode yang mudah dibaca lebih mudah diuji dan dipelihara.'],
                ],
            ],
            [
                'title' => 'Looping dan Iterasi',
                'short_title' => 'Looping',
                'slug' => 'looping-javascript',
                'description' => 'Mengulang pekerjaan dengan for, while, for...of, dan memilih iterasi sesuai data.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Gunakan perulangan untuk memproses data berulang dan pastikan kondisi berhenti tercapai.

**Prasyarat:** array dan conditional dasar. **Estimasi:** 35 menit.

## Teori dan subbab
`for` sesuai saat jumlah iterasi atau indeks diperlukan; `while` mengulang selama kondisi tetap truthy; `for...of` membaca nilai iterable seperti array. Pilih bentuk yang paling jelas. Pastikan state kondisi berubah agar loop berhenti dan hindari perulangan tanpa batas.

`break` keluar dari loop; `continue` melewati sisa iterasi saat ini. Untuk mengubah array menjadi hasil baru, metode seperti `map` dan `filter` dapat lebih deklaratif, tetapi loop tetap penting untuk dipahami.

```js
const topik = ["HTML", "CSS", "JavaScript"];
for (const nama of topik) {
  console.log(nama);
}
```
for...of memberi setiap nilai array tanpa perlu mengelola indeks manual.

## Latihan dan ringkasan
Jumlahkan angka dalam array menggunakan `for`, lalu ulangi dengan metode array yang sesuai. Bandingkan kejelasan kedua bentuk.

Referensi: MDN Web Docs, "Loops and iteration".
MARKDOWN,
                'questions' => [
                    ['Loop yang nyaman untuk membaca nilai iterable adalah?', 'for...of', 'if...else', 'switch', 'for...of mengambil nilai dari iterable.'],
                    ['Apa yang dapat menyebabkan while berjalan tanpa akhir?', 'Kondisi berhenti tidak pernah berubah menjadi false', 'Array berisi tiga item', 'Memakai const', 'Loop while perlu kondisi yang akhirnya berhenti.'],
                    ['Perintah untuk keluar dari loop adalah?', 'break', 'continue', 'return-to-loop', 'break menghentikan loop terdekat.'],
                    ['Apa efek continue?', 'Melewati sisa iterasi saat ini', 'Keluar dari semua fungsi', 'Menghapus array', 'continue melanjutkan ke iterasi berikutnya.'],
                    ['Kapan for klasik sering sesuai?', 'Saat indeks atau jumlah iterasi perlu dikendalikan', 'Untuk memilih class CSS', 'Untuk memuat font', 'for klasik memberikan kontrol inisialisasi, kondisi, dan increment.'],
                    ['Apa nilai yang diberikan for...of saat membaca array?', 'Nilai item', 'Nama property prototype', 'Selector CSS', 'for...of mengiterasi nilai iterable.'],
                    ['Apa fungsi map pada array?', 'Membuat array baru dari hasil transformasi tiap item', 'Menghapus semua item permanen', 'Menentukan urutan CSS', 'map mengembalikan array hasil pemetaan.'],
                    ['Apa fungsi filter pada array?', 'Membuat array baru dari item yang lolos kondisi', 'Mengubah semua angka ke string', 'Menghentikan browser', 'filter memilih item berdasarkan predicate.'],
                    ['Apa yang perlu dipastikan pada loop berindeks?', 'Indeks bergerak menuju kondisi berhenti', 'Indeks selalu negatif', 'Kondisi tidak pernah berubah', 'Update indeks dan batas mencegah loop tak berujung.'],
                    ['Kapan while sesuai?', 'Saat pengulangan bergantung pada kondisi yang berubah', 'Hanya untuk array kosong', 'Untuk membuat object', 'while berjalan selama kondisinya truthy.'],
                ],
            ],
            [
                'title' => 'Function',
                'short_title' => 'Function',
                'slug' => 'function-javascript',
                'description' => 'Mendefinisikan fungsi, parameter, nilai balik, scope, dan arrow function.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Pecah pekerjaan menjadi fungsi kecil dengan input, output, dan tanggung jawab yang jelas.

**Prasyarat:** variabel, conditional, dan operator. **Estimasi:** 35 menit.

## Teori dan subbab
Function declaration dapat dipanggil sebelum definisinya karena hoisting. Function expression dan arrow function disimpan dalam binding dan mengikuti aturan inisialisasinya. Parameter adalah nama input; argumen adalah nilai yang diberikan saat pemanggilan. `return` mengirim hasil dan menghentikan fungsi.

Variabel lokal dibatasi scope fungsi atau blok. Hindari mengubah state global tanpa alasan. Arrow function ringkas untuk callback dan memiliki perilaku `this` leksikal yang berbeda dari function biasa.

```js
function hitungTotal(harga, jumlah) {
  return harga * jumlah;
}
const total = hitungTotal(12000, 3);
```
Fungsi menerima dua parameter dan mengembalikan satu hasil.

## Latihan dan ringkasan
Buat fungsi untuk menghitung rata-rata dan fungsi lain untuk menentukan status lulus. Uji input normal dan nilai batas.

Referensi: MDN Web Docs, "Functions".
MARKDOWN,
                'questions' => [
                    ['Apa yang dikembalikan fungsi secara eksplisit?', 'Nilai setelah return', 'Semua variabel global', 'Nama file JavaScript', 'return menentukan nilai hasil fungsi.'],
                    ['Apa itu parameter?', 'Nama input dalam definisi fungsi', 'Nilai aktual pada pemanggilan saja', 'Komentar fungsi', 'Parameter dideklarasikan di signature fungsi.'],
                    ['Apa itu argumen?', 'Nilai yang diberikan ketika fungsi dipanggil', 'Nama property CSS', 'Tipe file', 'Argumen adalah nilai aktual yang dikirim ke parameter.'],
                    ['Apa yang terjadi setelah return dijalankan?', 'Fungsi berhenti dan mengembalikan nilai', 'Loop global dimulai', 'Fungsi berjalan ulang otomatis', 'return mengakhiri eksekusi fungsi saat itu.'],
                    ['Variabel yang dideklarasikan dalam blok let umumnya memiliki scope?', 'Blok', 'Seluruh internet', 'CSS stylesheet', 'let dan const memiliki block scope.'],
                    ['Kegunaan umum arrow function adalah?', 'Callback atau fungsi ringkas', 'Membuat elemen HTML langsung tanpa DOM', 'Mengganti semua class', 'Arrow function sering dipakai sebagai callback.'],
                    ['Apa perbedaan penting this pada arrow function?', 'Diambil secara leksikal dari scope sekitarnya', 'Selalu menunjuk window', 'Selalu undefined', 'Arrow function tidak membuat binding this sendiri.'],
                    ['Apa manfaat fungsi kecil dengan satu tanggung jawab?', 'Lebih mudah diuji dan digunakan ulang', 'Selalu berjalan lebih cepat', 'Menghindari semua error otomatis', 'Pemisahan tanggung jawab membuat kode mudah dipahami dan diuji.'],
                    ['Apa hasil function yang tidak memiliki return eksplisit?', 'undefined', 'null', 'false selalu', 'Fungsi tanpa return mengembalikan undefined.'],
                    ['Di mana sebaiknya state global dihindari?', 'Saat fungsi dapat menerima input dan mengembalikan hasil', 'Dalam komentar', 'Di judul dokumen', 'Input/output eksplisit mengurangi ketergantungan state global.'],
                ],
            ],
            [
                'title' => 'Array',
                'short_title' => 'Array',
                'slug' => 'array-javascript',
                'description' => 'Menyimpan kumpulan data berurutan dan menggunakan metode array yang umum.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Buat array, baca item, dan gunakan metode iterasi tanpa mengubah data secara tidak sengaja.

**Prasyarat:** tipe data, loop, dan function. **Estimasi:** 35 menit.

## Teori dan subbab
Array menyimpan kumpulan nilai berurutan dan menggunakan indeks mulai dari nol. `length` menunjukkan jumlah item. `push` menambahkan item di akhir dan mengubah array; `map`, `filter`, dan `find` membantu mengubah, memilih, atau mencari nilai.

Gunakan metode yang sesuai dengan maksud. `map` menghasilkan array baru dengan panjang yang sama; `filter` menghasilkan item yang lolos kondisi; `find` mengembalikan item pertama yang cocok atau undefined. Hindari mutation bila data perlu dipertahankan untuk perubahan state yang dapat diprediksi.

```js
const nilai = [70, 85, 60];
const lulus = nilai.filter((angka) => angka >= 70);
const label = lulus.map((angka) => `Nilai: ${angka}`);
```

## Latihan dan ringkasan
Kelola daftar kursus: filter kursus aktif, ubah nama menjadi label, dan cari satu kursus berdasarkan id.

Referensi: MDN Web Docs, "Indexed collections".
MARKDOWN,
                'questions' => [
                    ['Indeks elemen pertama array adalah?', '0', '1', '-1', 'Array JavaScript menggunakan indeks berbasis nol.'],
                    ['Apa fungsi length?', 'Menunjukkan jumlah item array', 'Mengembalikan indeks terakhir', 'Mengurutkan array', 'length menyimpan jumlah elemen.'],
                    ['Metode untuk membuat array hasil transformasi setiap item adalah?', 'map', 'filter', 'find', 'map menghasilkan nilai transformasi untuk tiap elemen.'],
                    ['Metode untuk memilih semua item yang lolos kondisi adalah?', 'filter', 'map', 'join', 'filter mengembalikan array subset yang memenuhi predicate.'],
                    ['Apa yang dikembalikan find jika tidak ada item cocok?', 'undefined', 'Array kosong', 'false selalu', 'find mengembalikan undefined saat tidak ditemukan.'],
                    ['Apakah push mengubah array asal?', 'Ya', 'Tidak, selalu immutable', 'Hanya jika array kosong', 'push menambahkan item ke array yang sama.'],
                    ['Metode yang tepat untuk mengubah item menjadi satu string adalah?', 'join', 'filter', 'findIndex', 'join menggabungkan elemen menjadi string.'],
                    ['Apa nilai hasil map terhadap array tiga item?', 'Array baru dengan tiga hasil pemetaan', 'Boolean saja', 'Selalu array kosong', 'map menghasilkan satu nilai untuk setiap item asal.'],
                    ['Apa fungsi find?', 'Mengembalikan item pertama yang cocok', 'Mengembalikan semua item yang cocok', 'Menghapus item terakhir', 'find berhenti pada kecocokan pertama.'],
                    ['Apa keuntungan menghindari mutation yang tak perlu?', 'Perubahan data lebih mudah diprediksi', 'Array otomatis tersimpan di server', 'JavaScript tidak perlu tipe data', 'Immutability membantu menelusuri perubahan state.'],
                ],
            ],
            [
                'title' => 'Object',
                'short_title' => 'Object',
                'slug' => 'object-javascript',
                'description' => 'Menyimpan data bernama, mengakses property, dan memahami destructuring serta spread.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Representasikan entitas dengan object, baca property dengan aman, dan salin data secara terkontrol.

**Prasyarat:** variabel, array, dan function. **Estimasi:** 35 menit.

## Teori dan subbab
Object menyimpan pasangan key-value. Gunakan dot notation untuk key identifier yang valid dan bracket notation untuk key dinamis. Destructuring mengekstrak property ke binding lokal. Spread `...` membuat salinan dangkal; object bertingkat tetap berbagi referensi pada lapisan dalam.

Periksa property yang mungkin tidak ada sebelum mengakses turunannya. Opsional chaining `?.` membantu membaca jalur yang mungkin nullish, tetapi jangan menggunakannya untuk menyembunyikan kesalahan data yang seharusnya wajib ada.

```js
const kursus = { nama: "CSS", level: "pemula" };
const { nama, level } = kursus;
const kursusBaru = { ...kursus, level: "menengah" };
```
Spread menyalin property tingkat pertama lalu menimpa level.

## Latihan dan ringkasan
Buat object profil kursus, lakukan destructuring, lalu buat versi baru dengan spread tanpa mengubah object asli.

Referensi: MDN Web Docs, "Working with objects".
MARKDOWN,
                'questions' => [
                    ['Struktur object terdiri atas?', 'Pasangan key-value', 'Baris dan kolom saja', 'Instruksi shell', 'Object menyimpan property bernama dengan nilai.'],
                    ['Akses kursus.nama menggunakan?', 'Dot notation', 'Array slicing', 'CSS selector', 'Dot notation membaca property dengan key identifier.'],
                    ['Kapan bracket notation berguna?', 'Saat nama key dinamis atau bukan identifier biasa', 'Hanya untuk komentar', 'Untuk membuat HTML', 'Bracket notation menerima ekspresi key.'],
                    ['Apa fungsi destructuring object?', 'Mengambil property ke binding lokal', 'Menghapus semua property', 'Membuat class CSS', 'Destructuring mengekstrak nilai property.'],
                    ['Apa yang dilakukan spread pada object?', 'Menyalin property enumerable ke object baru', 'Membuat deep clone otomatis', 'Mengubah object menjadi array selalu', 'Spread membuat salinan dangkal property.'],
                    ['Apakah spread membuat deep copy object bertingkat?', 'Tidak', 'Ya, selalu rekursif', 'Hanya untuk string', 'Nested objects tetap berbagi referensi pada shallow copy.'],
                    ['Apa fungsi optional chaining ?.?', 'Menghentikan akses berantai bila nilai nullish', 'Membandingkan nilai', 'Menghapus key', '?. menghasilkan undefined alih-alih error pada akses nullish.'],
                    ['Apa risiko memakai optional chaining berlebihan?', 'Kesalahan data wajib dapat tersamarkan', 'Object berubah menjadi function', 'Key berubah ke uppercase', 'Validasi data tetap diperlukan untuk property wajib.'],
                    ['Apakah object const dapat diubah propertinya?', 'Ya, const hanya membatasi reassignment binding', 'Tidak, semua isinya otomatis readonly', 'Hanya jika dibekukan', 'Mutasi property masih diperbolehkan kecuali dibatasi terpisah.'],
                    ['Apa yang terjadi pada { ...kursus, level: "menengah" }?', 'Object baru memiliki level menengah dan property lain disalin', 'Object kursus otomatis dihapus', 'Semua property menjadi array', 'Spread menyalin lalu property level yang ditulis belakangan menimpa nilai lama.'],
                ],
            ],
            [
                'title' => 'DOM',
                'short_title' => 'DOM',
                'slug' => 'dom-javascript',
                'description' => 'Memilih elemen DOM, memperbarui teks dan class, serta membangun node secara aman.',
                'duration' => 40,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Pilih elemen halaman, ubah teks atau class, dan buat elemen baru tanpa memasukkan HTML tidak tepercaya.

**Prasyarat:** HTML, function, dan event dasar. **Estimasi:** 40 menit.

## Teori dan subbab
DOM menghubungkan struktur HTML dengan API JavaScript. `querySelector` mengambil elemen pertama yang cocok; `querySelectorAll` mengembalikan kumpulan node. `textContent` mengubah teks secara aman, sedangkan `classList` menambah, menghapus, atau men-toggle class. `createElement` dan `append` membangun node baru.

Hindari memasukkan input pengguna melalui `innerHTML` tanpa sanitasi; teks tak tepercaya dapat menjadi markup aktif. Pilih `textContent` bila yang dimaksud adalah teks biasa. Jalankan skrip setelah DOM tersedia dengan `defer` atau event `DOMContentLoaded`.

```js
const judul = document.querySelector("#judul");
judul.textContent = "Kursus tersedia";
judul.classList.add("aktif");
```

## Latihan dan ringkasan
Buat tombol yang mengubah teks status dan class kartu. Masukkan string uji yang berisi tanda kurung sudut dan pastikan ditampilkan sebagai teks.

Referensi: MDN Web Docs, "Document Object Model".
MARKDOWN,
                'questions' => [
                    ['Apa fungsi querySelector?', 'Mengambil elemen pertama yang cocok dengan selector', 'Membuat stylesheet', 'Menjalankan query SQL', 'querySelector mengembalikan kecocokan pertama atau null.'],
                    ['Apa hasil querySelectorAll?', 'Kumpulan semua elemen yang cocok', 'Hanya object window', 'Nilai boolean', 'querySelectorAll menghasilkan NodeList yang cocok.'],
                    ['Property untuk memperbarui teks biasa dengan aman adalah?', 'textContent', 'innerHTML selalu', 'outerScript', 'textContent memasukkan konten sebagai teks.'],
                    ['Apa fungsi classList.add()?', 'Menambahkan class pada elemen', 'Menghapus elemen dari DOM', 'Membuat file CSS', 'classList.add menambahkan token class.'],
                    ['Mengapa innerHTML dengan input tidak tepercaya berisiko?', 'Markup berbahaya dapat diinterpretasikan browser', 'Mengubah gambar menjadi teks', 'Menghapus semua CSS', 'HTML yang dimasukkan dapat menjadi sumber XSS.'],
                    ['API untuk membuat elemen DOM baru adalah?', 'document.createElement()', 'document.newTag()', 'window.makeHtml()', 'createElement membuat node elemen.'],
                    ['Bagaimana menambahkan node sebagai anak?', 'append()', 'querySelector()', 'typeof()', 'append memasukkan node atau teks ke anak elemen.'],
                    ['Apa cara menunggu markup selesai diparse?', 'Gunakan script defer atau DOMContentLoaded', 'Jalankan sebelum doctype', 'Matikan browser cache', 'defer dan DOMContentLoaded memastikan DOM tersedia.'],
                    ['Apa hasil querySelector jika tidak ditemukan kecocokan?', 'null', 'Array dengan satu item', 'false string', 'querySelector mengembalikan null saat tidak ada elemen.'],
                    ['Apa manfaat classList.toggle()?', 'Mengubah keberadaan class tanpa menyusun string class manual', 'Mengganti seluruh HTML', 'Menjalankan fetch', 'toggle menambah atau menghapus class.'],
                ],
            ],
            [
                'title' => 'Events dan Fetch API',
                'short_title' => 'Events dan Fetch API',
                'slug' => 'events-dan-fetch-api',
                'description' => 'Menangani event browser dan mengambil data asynchronous dengan pemeriksaan status.',
                'duration' => 40,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Daftarkan event listener, cegah perilaku bawaan ketika perlu, dan tangani Fetch API secara asynchronous.

**Prasyarat:** DOM, function, promise, dan object. **Estimasi:** 40 menit.

## Teori dan subbab
`addEventListener` memasang handler tanpa menimpa handler lain. Event object memberikan informasi target dan aksi. Untuk form, `preventDefault()` menghentikan submit bawaan saat aplikasi perlu memvalidasi atau mengirim data sendiri.

`fetch()` mengembalikan Promise. Periksa `response.ok` karena HTTP 404/500 tidak otomatis me-reject Promise. Setelah itu parse body dengan `response.json()`, dan gunakan `try/catch` untuk menangani kegagalan jaringan atau parsing. Jangan menaruh secret key pada kode frontend.

```js
async function ambilData() {
  const response = await fetch("/api/items");
  if (!response.ok) throw new Error("Permintaan gagal");
  return response.json();
}
```
Endpoint contoh harus tersedia di aplikasi yang menjalankan kode ini.

## Praktik dan ringkasan
Buat form lokal yang memvalidasi input pada event submit. Tampilkan status loading, tangani kegagalan, dan jangan menyatakan fetch berhasil sebelum response valid.

Referensi: MDN Web Docs, "Event reference" dan "Using the Fetch API".
MARKDOWN,
                'questions' => [
                    ['API untuk memasang event handler adalah?', 'addEventListener()', 'addEvent()', 'listenFor()', 'addEventListener memasang listener pada target.'],
                    ['Event apa yang umum dipakai untuk menangani pengiriman form?', 'submit', 'hover', 'resize-only', 'submit terjadi saat form dikirim.'],
                    ['Apa fungsi event.preventDefault()?', 'Mencegah perilaku default event', 'Menghapus event listener', 'Mengubah event menjadi promise', 'preventDefault menghentikan aksi default yang dapat dicegah.'],
                    ['Apa yang dikembalikan fetch()?', 'Promise', 'String HTML langsung', 'Boolean', 'fetch bersifat asynchronous dan mengembalikan Promise.'],
                    ['Apakah response 404 otomatis membuat fetch reject?', 'Tidak', 'Ya, selalu', 'Hanya jika JSON', 'fetch tetap resolve untuk response HTTP error; periksa response.ok.'],
                    ['Bagaimana memeriksa status HTTP sukses?', 'response.ok', 'response.isJson', 'response.finished', 'response.ok menunjukkan status di rentang sukses.'],
                    ['Apa yang dilakukan response.json()?', 'Mem-parsing body response sebagai JSON secara asynchronous', 'Mengirim JSON ke server', 'Menghapus response', 'json() membaca dan mem-parsing body.'],
                    ['Apa kegunaan try/catch pada async fetch?', 'Menangani kegagalan jaringan atau parsing', 'Menyembunyikan semua error tanpa log', 'Mengubah HTTP menjadi HTTPS', 'try/catch menangani exception yang dilempar dari await.'],
                    ['Di mana secret API key sebaiknya tidak diletakkan?', 'Kode JavaScript frontend yang dikirim ke browser', 'Secret manager server', 'Environment backend', 'Kode frontend dapat dilihat pengguna.'],
                    ['Kapan aplikasi boleh menampilkan status berhasil?', 'Setelah response dan data berhasil diverifikasi', 'Begitu tombol diklik', 'Sebelum fetch dipanggil', 'UI harus menunggu hasil aktual dan memeriksa response.'],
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
            ['Atribut script yang menunggu parsing HTML selesai sebelum eksekusi adalah?', 'defer', 'async-only', 'href', 'defer menjalankan skrip setelah dokumen selesai diparse.'],
            ['Deklarasi untuk binding yang tidak ditetapkan ulang adalah?', 'const', 'var', 'reassign', 'const membatasi reassignment binding.'],
            ['Operator perbandingan ketat adalah?', '===', '==', '=', '=== membandingkan tipe dan nilai.'],
            ['Operator nullish coalescing adalah?', '??', '||=', '?:', '?? hanya fallback untuk nullish values.'],
            ['Cabang default pada if adalah?', 'else', 'return', 'continue', 'else berjalan jika kondisi sebelumnya tidak terpenuhi.'],
            ['Perintah untuk menghentikan loop adalah?', 'break', 'continue', 'debugger', 'break keluar dari loop.'],
            ['Apa yang dilakukan return di fungsi?', 'Mengembalikan nilai dan mengakhiri pemanggilan', 'Mengulang fungsi otomatis', 'Membuat variabel global', 'return mengakhiri fungsi.'],
            ['Indeks pertama array adalah?', '0', '1', '-1', 'Array menggunakan zero-based index.'],
            ['Metode untuk mengubah tiap item menjadi nilai baru adalah?', 'map', 'filter', 'find', 'map memetakan setiap item.'],
            ['Apa hasil find ketika tak ada kecocokan?', 'undefined', 'Array kosong', 'NaN', 'find mengembalikan undefined bila tidak menemukan item.'],
            ['Object menyimpan?', 'Pasangan key-value', 'Hanya angka berurutan', 'Aturan CSS', 'Object memiliki property key-value.'],
            ['Apakah spread object melakukan deep clone?', 'Tidak, salinannya dangkal', 'Ya, selalu', 'Hanya pada array kosong', 'Spread menyalin property tingkat pertama.'],
            ['API untuk memilih satu elemen DOM adalah?', 'querySelector()', 'queryAllOnly()', 'findHtml()', 'querySelector mengambil kecocokan pertama.'],
            ['Cara aman memasukkan teks pengguna ke elemen adalah?', 'textContent', 'innerHTML tanpa sanitasi', 'document.write()', 'textContent tidak menginterpretasikan string sebagai HTML.'],
            ['API untuk menangani event adalah?', 'addEventListener()', 'addSelector()', 'fetchEvent()', 'addEventListener mendaftarkan handler.'],
            ['Apa hasil pemanggilan fetch?', 'Promise', 'Response sinkron langsung', 'Array selalu', 'fetch mengembalikan Promise.'],
            ['Apa yang harus dilakukan untuk HTTP 500 dari fetch?', 'Periksa response.ok dan tangani sebagai kegagalan', 'Anggap fetch pasti reject', 'Tampilkan sukses', 'Status HTTP error tidak otomatis reject Promise fetch.'],
            ['Metode untuk parse JSON response adalah?', 'response.json()', 'response.parseJsonNow()', 'JSON.send()', 'response.json() membaca dan mem-parsing body.'],
            ['Event untuk memvalidasi form saat dikirim adalah?', 'submit', 'mouseenter', 'DOMContentLoaded saja', 'Handler submit dapat memvalidasi sebelum pengiriman.'],
            ['Di mana secret API key tidak boleh disimpan?', 'JavaScript frontend yang dikirim ke browser', 'Server dengan akses terbatas', 'Secret manager', 'Pengguna dapat membaca kode frontend dan mengambil secret.'],
        ];
    }
}
