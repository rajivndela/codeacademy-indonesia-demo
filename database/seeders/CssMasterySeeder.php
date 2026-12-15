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

class CssMasterySeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'css-mastery')->first();
        $instructor = User::whereHas('role', fn ($query) => $query->where('name', 'instruktur'))
            ->orderBy('id')
            ->first();

        if (! $category || ! $instructor) {
            throw new RuntimeException('Jalankan seeder role dan kategori sebelum kurikulum CSS.');
        }

        $chapters = $this->chapters();
        $course = Course::updateOrCreate(
            ['slug' => 'css-mastery-dari-nol'],
            [
                'category_id' => $category->id,
                'instructor_id' => $instructor->id,
                'title' => 'CSS Mastery: Dari Dasar ke Responsif',
                'description' => 'Kurikulum CSS pemula yang membahas selektor, warna, tipografi, layout, responsivitas, dan animasi.',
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
                [
                    'title' => $chapter['title'],
                    'description' => $chapter['description'],
                ],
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
            ['course_id' => $course->id, 'title' => 'Ujian Akhir CSS Mastery'],
            [
                'description' => 'Ujian komprehensif CSS dari selektor hingga desain responsif.',
                'type' => 'exam',
                'duration_minutes' => 45,
                'passing_grade' => 75,
                'attempt_limit' => 2,
                'shuffle_questions' => true,
            ],
        );
        $this->seedQuestions($exam, $this->finalExamQuestions());

        Assignment::updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Proyek Akhir: Responsive Landing Page'],
            [
                'created_by' => $instructor->id,
                'description' => <<<'PROJECT'
Tujuan: membangun landing page responsif untuk produk atau layanan pilihan.

Persyaratan:
1. Gunakan HTML semantik dan stylesheet CSS eksternal.
2. Buat hero, bagian fitur, testimoni, dan ajakan bertindak.
3. Terapkan tipografi, warna, jarak, Flexbox atau Grid secara konsisten.
4. Pastikan layout berfungsi pada lebar 360 px, 768 px, dan 1280 px.
5. Tambahkan fokus keyboard yang terlihat dan hormati prefers-reduced-motion.

Langkah: buat wireframe sederhana; susun HTML; tentukan token warna dan tipografi; bangun layout; tambahkan breakpoint seperlunya; uji pada ukuran layar dan keyboard; kemas berkas sumber ke ZIP.

Tools: editor teks, browser modern, dan DevTools.

Rubrik (100 poin): struktur dan konsistensi 20; layout 25; responsivitas 25; aksesibilitas 15; kerapian kode 15.

Pengumpulan: unggah ZIP berisi HTML, CSS, aset yang digunakan, dan README singkat. Instruktur menilai proyek serta memberikan feedback melalui halaman pengumpulan tugas.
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
                [
                    'type' => 'multiple_choice',
                    'points' => 1,
                    'explanation' => $explanation,
                ],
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
                'title' => 'Pengenalan CSS',
                'short_title' => 'Pengenalan CSS',
                'slug' => 'pengenalan-css',
                'description' => 'Memahami peran CSS dan cara menghubungkannya ke dokumen HTML.',
                'duration' => 25,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Jelaskan fungsi CSS, kenali aturan CSS, dan hubungkan stylesheet eksternal ke halaman HTML.

**Prasyarat:** memahami HTML dasar. **Estimasi:** 25 menit.

## Pengantar dan teori
CSS (Cascading Style Sheets) mengatur presentasi dokumen: warna, tipografi, jarak, dan layout. CSS tidak menggantikan HTML; HTML menyatakan struktur, sementara CSS menentukan bagaimana struktur ditampilkan. Satu aturan CSS memiliki selector dan deklarasi. Deklarasi berisi property dan value, misalnya `color: #17324d;`.

Cara yang dianjurkan untuk situs biasa adalah stylesheet eksternal. Simpan aturan di berkas `.css`, lalu tautkan dari `head` dengan `link rel="stylesheet"`. Browser menerapkan aturan yang cocok setelah memproses selector dan cascade. Perubahan pada satu berkas CSS dapat memperbarui banyak halaman.

```html
<link rel="stylesheet" href="styles.css">
```
```css
h1 {
  color: #17324d;
  margin-bottom: 1rem;
}
```
Selector `h1` memilih heading; setiap deklarasi mengatur satu property dan value.

## Latihan, tugas, ringkasan
Buat `styles.css`, tautkan ke halaman HTML, lalu ubah warna dan jarak heading. Gunakan DevTools untuk memeriksa aturan yang diterapkan.

Referensi: MDN Web Docs, "CSS: Cascading Style Sheets".
MARKDOWN,
                'questions' => [
                    ['Apa peran utama CSS?', 'Mengatur presentasi dan layout dokumen', 'Menyimpan data relasional', 'Mengirim email', 'CSS mengatur tampilan dokumen, bukan struktur atau penyimpanan data.'],
                    ['Dalam aturan CSS, bagian yang memilih elemen disebut?', 'Selector', 'Value', 'Comment', 'Selector menentukan elemen yang menerima deklarasi.'],
                    ['Apa pasangan yang membentuk deklarasi?', 'Property dan value', 'Tag dan atribut', 'File dan folder', 'Deklarasi CSS memiliki property dan value.'],
                    ['Elemen HTML apa yang biasa memuat stylesheet eksternal?', 'link dengan rel="stylesheet"', 'script dengan type="css"', 'style dengan href', 'link rel stylesheet menghubungkan berkas CSS.'],
                    ['Apa ekstensi umum berkas stylesheet?', '.css', '.style', '.htmlcss', 'Berkas CSS menggunakan ekstensi .css.'],
                    ['Mengapa CSS eksternal berguna?', 'Aturan dapat digunakan ulang di beberapa halaman', 'Menghapus kebutuhan HTML', 'Menjalankan query database', 'Satu stylesheet dapat dibagikan oleh banyak dokumen.'],
                    ['Apa arti deklarasi color: red?', 'Mengatur warna teks elemen yang dipilih', 'Mengatur alamat tautan', 'Mengubah konten elemen', 'color mengatur warna foreground teks.'],
                    ['Apa yang dimaksud cascade secara umum?', 'Proses menentukan deklarasi yang menang saat beberapa aturan cocok', 'Cara mengompres gambar', 'Cara menyusun tabel HTML', 'Cascade membantu memilih nilai akhir dari aturan yang bersaing.'],
                    ['Manakah contoh selector elemen?', 'h1', '#judul', '.kartu', 'h1 memilih semua elemen h1.'],
                    ['CSS menggantikan HTML untuk menyusun struktur?', 'Tidak', 'Ya, untuk semua halaman', 'Ya, jika memakai Grid', 'HTML tetap menyatakan struktur; CSS mengatur presentasinya.'],
                ],
            ],
            [
                'title' => 'Selector dan Cascade',
                'short_title' => 'Selector dan Cascade',
                'slug' => 'selector-dan-cascade-css',
                'description' => 'Memilih elemen dengan selector elemen, class, ID, kombinator, dan memahami specificity.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Gunakan selector yang terarah dan jelaskan bagaimana cascade memilih deklarasi akhir.

**Prasyarat:** aturan dan deklarasi CSS. **Estimasi:** 35 menit.

## Teori dan subbab
Selector elemen seperti `p` memilih semua paragraf. `.kelas` memilih elemen dengan class tertentu; `#id` memilih satu elemen dengan ID unik. Selector kombinator seperti `.kartu p` memilih paragraf di dalam kartu. Gunakan class untuk gaya yang dapat digunakan ulang dan hindari selector terlalu panjang atau bergantung pada struktur DOM yang rapuh.

Jika beberapa aturan menetapkan property yang sama, browser mempertimbangkan origin, importance, specificity, dan urutan sumber. Secara sederhana, selector ID lebih spesifik daripada class, dan class lebih spesifik daripada selector elemen. `!important` bukan solusi rutin karena membuat aturan sulit diprediksi.

```css
p { color: #444; }
.peringatan { color: #9a3412; }
```
Paragraf dengan class `peringatan` mendapat warna dari selector class yang lebih spesifik.

## Latihan dan ringkasan
Buat tiga kartu, beri salah satunya class `unggulan`, dan atur gaya dengan class. Periksa computed styles di DevTools.

Referensi: MDN Web Docs, "CSS selectors" dan "Specificity".
MARKDOWN,
                'questions' => [
                    ['Selector p memilih?', 'Semua elemen p', 'Elemen dengan id p saja', 'Semua class p', 'Selector elemen memilih tag dengan nama tersebut.'],
                    ['Selector class ditulis dengan awalan?', '.', '#', '&', 'Selector class menggunakan titik.'],
                    ['Selector ID ditulis dengan awalan?', '#', '.', ':', 'Selector ID menggunakan tanda pagar.'],
                    ['Selector .card p memilih?', 'Elemen p di dalam elemen ber-class card', 'Semua elemen card yang berisi teks p', 'Elemen dengan id card', 'Spasi adalah combinator descendant.'],
                    ['Di antara selector elemen dan class, mana lebih spesifik?', 'Class', 'Selector elemen', 'Keduanya selalu sama', 'Class memiliki specificity lebih tinggi daripada selector elemen.'],
                    ['Apa tujuan umum class?', 'Menerapkan gaya yang dapat digunakan ulang pada banyak elemen', 'Menetapkan kunci database', 'Mengganti nama tag HTML', 'Class adalah cara reusable untuk mengelompokkan elemen.'],
                    ['Apa risiko memakai !important secara berlebihan?', 'Cascade menjadi sulit dipahami dan ditimpa', 'HTML tidak dapat dimuat', 'Selector berubah menjadi ID', '!important mempersulit pemeliharaan prioritas gaya.'],
                    ['Jika specificity sama, aturan mana biasanya menang?', 'Aturan yang muncul belakangan', 'Aturan yang lebih pendek', 'Aturan dalam file bernama a.css', 'Urutan sumber memecahkan seri specificity dalam konteks yang sama.'],
                    ['Untuk elemen unik, atribut HTML mana yang diseleksi dengan #?', 'id', 'class', 'name', 'Selector #id cocok dengan atribut id.'],
                    ['Praktik selector yang lebih mudah dipelihara adalah?', 'Gunakan class bermakna dan selector yang terarah', 'Buat rantai selector sangat panjang', 'Gunakan !important pada semua aturan', 'Selector sederhana mengurangi ketergantungan pada struktur markup.'],
                ],
            ],
            [
                'title' => 'Color dan Background',
                'short_title' => 'Warna dan Background',
                'slug' => 'color-dan-background-css',
                'description' => 'Menerapkan warna teks, warna latar, transparansi, dan gambar latar dengan kontras memadai.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Atur foreground dan background dengan format warna yang tepat serta jaga keterbacaan.

**Prasyarat:** selector dan deklarasi. **Estimasi:** 30 menit.

## Teori dan subbab
Property `color` mengatur warna teks; `background-color` mengatur warna latar elemen. CSS menerima nama warna, hex, `rgb()`, `hsl()`, serta bentuk modern dengan alpha. Gunakan design token berupa custom properties agar palet mudah diselaraskan.

Gambar latar dekoratif dapat diatur dengan `background-image`, `background-size`, dan `background-position`. Jangan menaruh informasi penting hanya pada gambar latar karena gambar tersebut tidak memiliki alt. Pastikan kontras teks terhadap latar memadai, dan jangan memakai warna sebagai satu-satunya penanda status.

```css
:root { --warna-utama: #123b2a; --warna-teks: #17211b; }
.hero { color: white; background-color: var(--warna-utama); }
```
Custom properties di `:root` dapat digunakan ulang melalui `var()`.

## Latihan dan ringkasan
Buat palet tiga warna dengan custom properties, uji teks pada latar terang dan gelap, lalu sampaikan status dengan label selain warna.

Referensi: MDN Web Docs, "CSS colors" dan WCAG, "Contrast (Minimum)".
MARKDOWN,
                'questions' => [
                    ['Property untuk warna teks adalah?', 'color', 'background', 'fill-text', 'color mengatur warna foreground teks.'],
                    ['Property untuk warna latar solid adalah?', 'background-color', 'font-color', 'text-background-image', 'background-color mengatur warna latar.'],
                    ['Format warna mana yang bisa menyatakan kanal hue?', 'hsl()', 'hex saja', 'keyword saja', 'HSL menyatakan hue, saturation, dan lightness.'],
                    ['Bagaimana memakai custom property --warna?', 'var(--warna)', 'use(--warna)', 'get(--warna)', 'Nilai custom property dibaca dengan var().'],
                    ['Di mana token global sering didefinisikan?', ':root', ':image', 'body::after saja', ':root memberi cakupan dokumen untuk custom properties.'],
                    ['Apa fungsi background-size: cover?', 'Memperbesar atau memperkecil gambar agar menutupi area', 'Memotong semua teks', 'Mengatur warna teks', 'cover menutupi area dan dapat memotong sebagian gambar.'],
                    ['Informasi penting sebaiknya tidak hanya disampaikan melalui?', 'Warna', 'Teks', 'Label', 'Pengguna dapat memiliki keterbatasan membedakan warna; tambahkan indikator lain.'],
                    ['Apa yang perlu diperiksa pada kombinasi teks dan latar?', 'Kontras dan keterbacaan', 'Nama file CSS', 'Jumlah selector', 'Kontras yang cukup mendukung aksesibilitas.'],
                    ['Apakah gambar background memiliki atribut alt HTML?', 'Tidak', 'Ya, selalu memakai alt di CSS', 'Ya, melalui href', 'Gambar latar CSS tidak memiliki atribut alt; gunakan elemen img untuk konten informatif.'],
                    ['Format warna CSS yang mencakup alpha/transparansi adalah?', 'rgba() atau hsl() dengan alpha', 'h1()', 'href()', 'Notasi warna modern dapat memuat komponen alpha.'],
                ],
            ],
            [
                'title' => 'Typography',
                'short_title' => 'Tipografi',
                'slug' => 'typography-css',
                'description' => 'Mengatur font, ukuran, tinggi baris, panjang baris, dan hirarki tipografi.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Bangun hirarki tipografi yang konsisten dan mudah dibaca pada berbagai ukuran layar.

**Prasyarat:** selector CSS. **Estimasi:** 30 menit.

## Teori dan subbab
`font-family` menerima daftar font fallback; akhiri dengan generik seperti `sans-serif`. `font-size` mengatur ukuran, `font-weight` ketebalan, `line-height` jarak vertikal baris, dan `letter-spacing` jarak huruf. Unit relatif seperti `rem` mengikuti ukuran dasar dokumen dan lebih mudah diskalakan daripada ukuran tetap yang berlebihan.

Gunakan panjang baris yang nyaman dibaca, hirarki heading yang konsisten, dan hindari teks terlalu kecil. Font web eksternal membutuhkan layanan dan pertimbangan privasi/performa; selalu sediakan fallback. Ukuran responsif dapat memakai `clamp()` dengan batas minimum dan maksimum.

```css
body { font-family: system-ui, sans-serif; line-height: 1.6; }
h1 { font-size: clamp(2rem, 5vw, 3.5rem); }
article { max-width: 68ch; }
```
`clamp()` membatasi ukuran fluid; `ch` membantu mengontrol panjang baris.

## Latihan dan ringkasan
Atur font body, heading, line-height, dan lebar artikel. Uji dengan zoom browser dan pada layar sempit.

Referensi: MDN Web Docs, "CSS fonts" dan "CSS values and units".
MARKDOWN,
                'questions' => [
                    ['Property untuk memilih jenis huruf adalah?', 'font-family', 'font-style-name', 'text-face', 'font-family menyatakan daftar keluarga font.'],
                    ['Mengapa daftar font sebaiknya memiliki fallback?', 'Agar teks tetap tampil saat font utama tidak tersedia', 'Agar CSS tidak perlu selector', 'Untuk menonaktifkan zoom', 'Browser beralih ke font berikutnya bila font sebelumnya gagal.'],
                    ['Property untuk jarak antarbaris adalah?', 'line-height', 'letter-spacing', 'word-break', 'line-height mengatur tinggi baris.'],
                    ['Unit rem relatif terhadap?', 'Ukuran font elemen root', 'Lebar gambar saat ini', 'Tinggi viewport saja', 'rem mengacu pada ukuran font elemen root.'],
                    ['Apa kegunaan clamp() pada ukuran font?', 'Membatasi nilai fluid antara minimum dan maksimum', 'Memotong teks secara permanen', 'Memuat font server', 'clamp menetapkan batas bawah, nilai pilihan, dan batas atas.'],
                    ['Property untuk ketebalan font adalah?', 'font-weight', 'font-thickness', 'text-width', 'font-weight mengatur bobot seperti 400 atau 700.'],
                    ['Apa manfaat membatasi panjang baris artikel?', 'Meningkatkan kenyamanan membaca', 'Mengubah HTML menjadi gambar', 'Menghilangkan kebutuhan responsif', 'Baris terlalu panjang membuat pelacakan teks melelahkan.'],
                    ['Apa yang dimaksud fallback font?', 'Font alternatif jika pilihan sebelumnya tidak tersedia', 'Font tersembunyi untuk cetak', 'Font yang menghapus karakter', 'Fallback menjaga teks tetap tampil pada lingkungan berbeda.'],
                    ['Apakah pengguna sebaiknya dapat memperbesar teks?', 'Ya, layout perlu tetap dapat digunakan saat zoom', 'Tidak, zoom harus dinonaktifkan', 'Hanya untuk judul', 'Konten perlu tetap terbaca pada pembesaran.'],
                    ['Property untuk jarak antarkarakter adalah?', 'letter-spacing', 'line-height', 'font-weight', 'letter-spacing mengatur jarak karakter.'],
                ],
            ],
            [
                'title' => 'Box Model',
                'short_title' => 'Box Model',
                'slug' => 'box-model-css',
                'description' => 'Memahami content, padding, border, margin, ukuran elemen, dan box-sizing.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Hitung ukuran kotak CSS dan gunakan `box-sizing` agar layout lebih mudah diprediksi.

**Prasyarat:** selector, warna, dan unit CSS. **Estimasi:** 35 menit.

## Teori dan subbab
Setiap elemen ditampilkan sebagai kotak dengan content, padding, border, dan margin. Pada `content-box`, `width` hanya mengukur area konten; padding dan border menambah ukuran luar. Pada `border-box`, ukuran yang ditetapkan sudah mencakup content, padding, serta border. Banyak proyek memilih `border-box` secara global agar perhitungan lebih intuitif.

Padding adalah ruang di dalam border; margin adalah ruang di luar border. Margin vertikal pada block tertentu dapat mengalami collapsing. Gunakan DevTools box model untuk melihat ukuran aktual sebelum mencoba memperbaiki layout dengan angka acak.

```css
*, *::before, *::after { box-sizing: border-box; }
.kartu { width: 20rem; padding: 1rem; border: 2px solid #444; margin: 1rem; }
```
Dengan border-box, lebar kartu tetap 20rem termasuk padding dan border.

## Latihan dan ringkasan
Buat dua kartu dengan width sama; coba content-box lalu border-box dan bandingkan ukuran luar.

Referensi: MDN Web Docs, "The box model".
MARKDOWN,
                'questions' => [
                    ['Urutan lapisan box model dari dalam ke luar adalah?', 'content, padding, border, margin', 'margin, content, border, padding', 'border, margin, padding, content', 'Content dikelilingi padding, border, lalu margin.'],
                    ['Pada content-box, width mengukur?', 'Area content tanpa padding dan border', 'Ukuran luar termasuk margin', 'Area border dan margin saja', 'content-box menetapkan width untuk content.'],
                    ['Apa efek box-sizing: border-box?', 'Width mencakup content, padding, dan border', 'Width hanya mengukur margin', 'Padding dihapus', 'border-box mencakup padding dan border pada ukuran yang ditentukan.'],
                    ['Padding berada di mana?', 'Di antara content dan border', 'Di luar margin', 'Di luar border', 'Padding adalah ruang dalam border.'],
                    ['Margin berada di mana?', 'Di luar border', 'Di antara content dan teks', 'Di dalam padding', 'Margin adalah ruang luar kotak.'],
                    ['Apa manfaat aturan global border-box?', 'Ukuran elemen lebih mudah diprediksi', 'Semua elemen menjadi inline', 'Menghilangkan kebutuhan layout', 'Ukuran yang ditentukan sudah mencakup padding dan border.'],
                    ['Tools browser apa yang membantu memeriksa box model?', 'DevTools', 'Pemutar video', 'Email client', 'Panel computed/layout DevTools menampilkan ukuran kotak.'],
                    ['Apakah margin termasuk dalam width border-box?', 'Tidak', 'Ya, selalu', 'Hanya pada gambar', 'border-box mencakup content, padding, border; margin tetap di luar.'],
                    ['Apa kemungkinan perilaku margin vertikal antar-block?', 'Sebagian margin dapat collapse', 'Selalu berubah menjadi padding', 'Selalu dijumlah dua kali', 'Margin collapsing berlaku pada konteks block tertentu.'],
                    ['Border adalah?', 'Garis tepi antara padding dan margin', 'Ruang antara baris teks', 'Area di dalam huruf', 'Border membatasi area padding/content dari margin.'],
                ],
            ],
            [
                'title' => 'Flexbox',
                'short_title' => 'Flexbox',
                'slug' => 'flexbox-css',
                'description' => 'Mengatur item satu dimensi dengan flex container, alignment, gap, dan wrapping.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Gunakan Flexbox untuk menyusun dan meratakan item dalam satu dimensi.

**Prasyarat:** box model dan selector. **Estimasi:** 35 menit.

## Teori dan subbab
Flexbox bekerja pada satu dimensi: baris atau kolom. `display: flex` menjadikan anak langsung sebagai flex item. `flex-direction` memilih sumbu utama; `justify-content` mengatur distribusi pada sumbu utama; `align-items` mengatur sumbu silang. `gap` memberi jarak antaritem tanpa margin khusus pada tiap anak.

Item dapat membesar atau mengecil dengan `flex`, dan baris dapat membungkus dengan `flex-wrap: wrap`. Ingat bahwa arti sumbu berubah saat `flex-direction` menjadi column. Untuk susunan dua dimensi yang kuat, pertimbangkan Grid.

```css
.menu { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }
.aksi { margin-inline-start: auto; }
```
Flex container mengatur anak langsung; gap memberi jarak konsisten.

## Latihan dan ringkasan
Buat bar navigasi yang itemnya rata vertikal dan membungkus di layar sempit. Uji perubahan arah sumbu.

Referensi: MDN Web Docs, "Basic concepts of flexbox".
MARKDOWN,
                'questions' => [
                    ['Flexbox paling alami mengatur layout pada?', 'Satu dimensi', 'Tiga dimensi', 'Hanya tabel', 'Flexbox menyusun item pada satu sumbu utama.'],
                    ['Property untuk mengaktifkan flex container adalah?', 'display: flex', 'position: flex', 'layout: row', 'display:flex membuat anak langsung menjadi flex item.'],
                    ['Property untuk arah sumbu utama adalah?', 'flex-direction', 'align-items', 'order-main', 'flex-direction memilih row atau column.'],
                    ['Pada default row, justify-content mengatur?', 'Distribusi pada sumbu utama horizontal', 'Sumbu silang vertikal', 'Urutan HTML', 'justify-content bekerja pada main axis.'],
                    ['Apa fungsi align-items?', 'Mengatur alignment item pada sumbu silang', 'Mengubah warna item', 'Memilih child selector', 'align-items mengatur cross-axis alignment.'],
                    ['Property untuk jarak antar-flex item adalah?', 'gap', 'spacing-flex', 'margin-container-only', 'gap memberi jarak antaritem.'],
                    ['Atribut CSS mana yang mengizinkan item turun ke baris berikutnya?', 'flex-wrap: wrap', 'flex-flow: break', 'overflow: next', 'flex-wrap mengizinkan pembungkusan.'],
                    ['Apa yang terjadi pada sumbu saat flex-direction: column?', 'Sumbu utama menjadi vertikal', 'Flexbox berubah menjadi Grid', 'Item menjadi fixed', 'Column mengubah main axis ke arah vertikal.'],
                    ['Flex item adalah?', 'Anak langsung dari flex container', 'Semua elemen halaman', 'Hanya pseudo-element', 'Hanya direct children yang menjadi flex items.'],
                    ['Untuk layout dua dimensi kompleks, teknologi CSS yang sering sesuai adalah?', 'Grid', 'Float saja', 'Text-indent', 'Grid dirancang untuk baris dan kolom dua dimensi.'],
                ],
            ],
            [
                'title' => 'CSS Grid',
                'short_title' => 'CSS Grid',
                'slug' => 'css-grid',
                'description' => 'Membangun layout dua dimensi dengan track, fr, gap, dan area grid.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Buat layout berbasis baris dan kolom serta pahami hubungan grid container dengan grid item.

**Prasyarat:** box model dan Flexbox. **Estimasi:** 35 menit.

## Teori dan subbab
`display: grid` membuat grid container. Tentukan kolom dengan `grid-template-columns`, baris dengan `grid-template-rows`, dan jarak menggunakan `gap`. Unit `fr` membagi ruang tersisa secara fleksibel. `repeat()` dan `minmax()` membantu membuat track adaptif tanpa daftar panjang.

Grid dapat menyusun item secara otomatis atau dengan `grid-column`, `grid-row`, dan named areas. Gunakan Flexbox untuk satu sumbu dan Grid saat relasi baris-kolom perlu dikendalikan bersama; keduanya dapat digunakan bersamaan.

```css
.katalog {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(14rem, 1fr));
  gap: 1rem;
}
```
auto-fit mengisi track yang muat; minmax menjaga kartu tidak terlalu sempit.

## Latihan, tugas, ringkasan
Buat katalog kartu dengan kolom yang berubah mengikuti lebar container. Uji pada layar sempit tanpa menetapkan lebar viewport tetap.

Referensi: MDN Web Docs, "CSS grid layout".
MARKDOWN,
                'questions' => [
                    ['Grid cocok untuk mengatur layout?', 'Dua dimensi: baris dan kolom', 'Hanya teks inline', 'Hanya satu item', 'Grid mengontrol dua sumbu layout.'],
                    ['Bagaimana mengaktifkan grid container?', 'display: grid', 'position: grid', 'grid: enabled', 'display:grid menjadikan elemen sebagai grid container.'],
                    ['Property untuk mendefinisikan kolom grid adalah?', 'grid-template-columns', 'grid-column-color', 'columns-grid', 'grid-template-columns menyatakan ukuran track kolom.'],
                    ['Apa makna unit fr dalam Grid?', 'Bagian dari ruang tersisa yang tersedia', 'Ukuran font root', 'Lebar tetap dalam piksel', 'fr membagi ruang bebas di grid container.'],
                    ['Apa kegunaan gap pada Grid?', 'Menentukan jarak antarbaris dan kolom', 'Mengubah urutan DOM', 'Menambah border otomatis', 'gap mengatur gutters antar-track.'],
                    ['Fungsi repeat() dalam definisi track adalah?', 'Mengulang pola ukuran track', 'Mengulang konten HTML', 'Menggandakan file CSS', 'repeat menghindari penulisan ukuran berulang.'],
                    ['Apa manfaat minmax()?', 'Menetapkan batas minimum dan maksimum track', 'Mengatur ukuran gambar asli', 'Memilih font fallback', 'minmax memberi rentang ukuran track.'],
                    ['Pada repeat(auto-fit, minmax(...)), auto-fit membantu?', 'Menyesuaikan jumlah track yang muat', 'Memaksa satu kolom selamanya', 'Menonaktifkan grid', 'auto-fit merapatkan track agar ruang tersedia digunakan.'],
                    ['Grid item adalah?', 'Anak grid container yang ditempatkan pada grid', 'Elemen di luar halaman', 'Hanya elemen dengan class bernama item', 'Grid item biasanya merupakan anak langsung grid container.'],
                    ['Apakah Grid dan Flexbox dapat digunakan bersama?', 'Ya, untuk bagian layout yang berbeda', 'Tidak, keduanya saling menonaktifkan', 'Hanya pada browser lama', 'Keduanya dapat digabung sesuai kebutuhan layout.'],
                ],
            ],
            [
                'title' => 'Position dan Stacking',
                'short_title' => 'Position',
                'slug' => 'position-css',
                'description' => 'Memahami static, relative, absolute, fixed, sticky, dan konteks stacking.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Pilih mode positioning sesuai kebutuhan dan pahami containing block serta stacking context.

**Prasyarat:** box model dan layout dasar. **Estimasi:** 35 menit.

## Teori dan subbab
`static` adalah perilaku normal. `relative` tetap berada dalam alur tetapi dapat digeser dan menjadi containing block bagi anak absolute. `absolute` keluar dari alur normal dan diposisikan relatif terhadap containing block terdekat. `fixed` biasanya relatif terhadap viewport; `sticky` bergerak normal hingga ambang scroll tertentu.

`z-index` mengatur urutan tumpukan pada konteks yang berlaku, tetapi nilai besar tidak selalu menempatkan elemen di atas segalanya karena stacking context dapat membatasi. Hindari memakai absolute positioning untuk seluruh layout; Flexbox dan Grid biasanya lebih tangguh.

```css
.kartu { position: relative; }
.label { position: absolute; inset-block-start: .5rem; inset-inline-end: .5rem; }
```
Kartu menjadi containing block; label ditempatkan pada sudut dalam kartu.

## Latihan dan ringkasan
Buat label badge di sudut kartu menggunakan relative dan absolute. Pastikan badge tidak menutupi informasi penting saat teks membesar.

Referensi: MDN Web Docs, "CSS positioning".
MARKDOWN,
                'questions' => [
                    ['Apa perilaku default position?', 'static', 'absolute', 'fixed', 'Elemen secara default mengikuti alur normal static.'],
                    ['Elemen relative umumnya tetap berada dalam?', 'Alur normal dokumen', 'Lapisan di luar semua layout', 'Viewport saja', 'relative menggeser visual tanpa mengeluarkan elemen dari flow.'],
                    ['Elemen absolute diposisikan terhadap?', 'Containing block terdekat yang sesuai', 'Selalu elemen html', 'Baris teks sebelumnya', 'Containing block bergantung pada ancestor positioning dan kondisi layout.'],
                    ['Apa yang biasanya menjadi acuan position: fixed?', 'Viewport', 'Parent dengan position: static saja', 'Ukuran font', 'fixed umumnya diposisikan relatif terhadap viewport.'],
                    ['Kapan sticky mulai menempel?', 'Setelah ambang offset saat scroll tercapai', 'Saat halaman pertama kali dibuka', 'Hanya saat elemen diklik', 'sticky berpindah dari flow ke posisi lekat setelah threshold.'],
                    ['Apa fungsi z-index?', 'Mengatur urutan tumpukan dalam stacking context', 'Mengatur zoom halaman', 'Mengubah indeks array', 'z-index memengaruhi urutan paint pada konteks terkait.'],
                    ['Mengapa z-index besar tidak selalu tampil paling atas?', 'Stacking context ancestor membatasi perbandingan', 'CSS mengabaikan semua angka', 'z-index hanya untuk gambar', 'Elemen dibandingkan dalam stacking context masing-masing.'],
                    ['Mengapa absolute positioning kurang cocok untuk seluruh layout?', 'Elemen keluar dari flow dan layout sulit adaptif', 'Tidak dapat mengatur warna', 'Tidak bisa dipakai pada kartu', 'Absolute tidak menyediakan alur layout normal antarelemen.'],
                    ['Kegunaan umum relative pada kartu adalah?', 'Menjadi containing block untuk badge absolute', 'Membuat kartu selalu fixed', 'Menghapus margin', 'Ancestor relative sering menjadi acuan anak absolute.'],
                    ['Apakah fixed selalu relatif terhadap parent terdekat?', 'Tidak, umumnya terhadap viewport kecuali kondisi khusus', 'Ya, selalu', 'Hanya jika parent memakai grid', 'Transformasi tertentu dapat mengubah containing block fixed.'],
                ],
            ],
            [
                'title' => 'Responsive Design',
                'short_title' => 'Responsive Design',
                'slug' => 'responsive-design-css',
                'description' => 'Menerapkan pendekatan mobile-first, fluid layout, media query, dan pengujian breakpoint.',
                'duration' => 40,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Buat halaman yang beradaptasi terhadap lebar layar, zoom, dan kebutuhan pengguna.

**Prasyarat:** ukuran CSS, Flexbox, dan Grid. **Estimasi:** 40 menit.

## Teori dan subbab
Desain responsif bukan sekadar membuat versi desktop dan mobile; layout harus menyesuaikan ruang yang tersedia. Mulai dari gaya dasar yang bekerja pada layar kecil, lalu tambahkan breakpoint saat konten memerlukannya. Media query `@media (min-width: ...)` dapat memperluas kolom ketika ruang cukup.

Gunakan ukuran fluid seperti `%`, `rem`, `min()`, `max()`, dan `clamp()`. Gambar konten dapat dibatasi dengan `max-width: 100%`. Tambahkan meta viewport pada HTML. Uji konten pada lebar sempit, tablet, desktop, zoom, dan orientasi berbeda; jangan memilih breakpoint hanya berdasarkan nama perangkat.

```css
.layout { display: grid; grid-template-columns: 1fr; gap: 1rem; }
@media (min-width: 48rem) {
  .layout { grid-template-columns: 16rem 1fr; }
}
```
Layout satu kolom menjadi dua ketika tersedia ruang minimal.

## Latihan dan ringkasan
Ubah halaman katalog agar kartu satu kolom di ponsel dan beberapa kolom saat lebar bertambah. Pastikan tidak ada scroll horizontal.

Referensi: MDN Web Docs, "Responsive design".
MARKDOWN,
                'questions' => [
                    ['Apa tujuan desain responsif?', 'Menyesuaikan layout dengan ruang dan kondisi perangkat', 'Membuat hanya satu ukuran tetap', 'Menyembunyikan semua teks di ponsel', 'Layout responsif menyesuaikan ruang dan kondisi tampilan.'],
                    ['Apa pendekatan mobile-first?', 'Mulai dari gaya layar kecil lalu perluas saat ruang cukup', 'Mulai dari TV lalu hapus semua gaya', 'Hanya memakai unit px', 'Mobile-first membangun baseline sederhana untuk layar kecil.'],
                    ['Aturan CSS untuk kondisi lebar layar tertentu disebut?', 'Media query', 'Keyframe', 'Attribute selector', 'Media query menerapkan aturan berdasarkan media/viewport.'],
                    ['Apa tujuan meta viewport pada HTML mobile?', 'Mengatur viewport agar layout memakai lebar perangkat', 'Mengganti warna browser', 'Memuat font web', 'Viewport mencegah halaman memakai layout desktop mini secara default.'],
                    ['Apa manfaat max-width: 100% pada gambar?', 'Mencegah gambar melampaui lebar kontainer', 'Memaksa gambar selalu selebar layar', 'Mengubah alt text', 'Gambar dapat mengecil agar sesuai ruang kontainer.'],
                    ['Kapan breakpoint sebaiknya dipilih?', 'Saat konten/layout membutuhkan perubahan', 'Hanya berdasarkan model ponsel terbaru', 'Setiap 100 piksel tanpa alasan', 'Breakpoint sebaiknya mengikuti kebutuhan konten.'],
                    ['Apa yang diuji pada layar sempit?', 'Keterbacaan, alur layout, dan scroll horizontal', 'Hanya warna logo', 'Jumlah file gambar', 'Pengujian responsif mencakup layout dan interaksi.'],
                    ['Apa fungsi clamp() dalam ukuran fluid?', 'Menetapkan nilai minimum, fleksibel, dan maksimum', 'Menonaktifkan media query', 'Membuat layout absolut', 'clamp menjaga ukuran tetap dalam rentang.'],
                    ['Apakah desain responsif hanya berarti memiliki breakpoint mobile?', 'Tidak', 'Ya', 'Ya, jika memakai Bootstrap', 'Responsivitas mencakup ukuran fluid dan penyesuaian ruang, bukan hanya breakpoint.'],
                    ['Apa tanda umum layout belum responsif?', 'Konten memaksa scroll horizontal pada ponsel', 'Teks memiliki line-height', 'Gambar punya alt', 'Overflow horizontal sering menandakan elemen terlalu lebar.'],
                ],
            ],
            [
                'title' => 'Animation dan Transition',
                'short_title' => 'Animasi dan Transition',
                'slug' => 'animation-dan-transition-css',
                'description' => 'Membuat transisi dan animasi singkat yang tetap menghormati preferensi gerakan pengguna.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Bedakan transition dan animation, gunakan timing yang wajar, dan dukung prefers-reduced-motion.

**Prasyarat:** selector, transform, dan pseudo-class dasar. **Estimasi:** 30 menit.

## Teori dan subbab
`transition` menginterpolasi perubahan property dari satu keadaan ke keadaan lain, misalnya saat hover atau focus. `animation` menggunakan `@keyframes` untuk rangkaian tahap yang lebih kompleks. Utamakan `transform` dan `opacity` untuk efek sederhana karena umumnya tidak memicu layout ulang sebanyak perubahan ukuran atau posisi flow.

Animasi harus singkat, tidak menghalangi tugas, dan tidak menjadi satu-satunya penanda interaksi. Pengguna dapat meminta gerakan dikurangi melalui `prefers-reduced-motion`; hormati preferensi tersebut dan sediakan keadaan akhir yang tetap jelas.

```css
.tombol { transition: transform 160ms ease, opacity 160ms ease; }
.tombol:hover { transform: translateY(-2px); }
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
}
```

## Latihan dan ringkasan
Tambahkan transisi kecil pada tombol hover dan focus. Uji dengan emulasi reduced motion di DevTools.

Referensi: MDN Web Docs, "Using CSS transitions" dan "Using CSS animations".
MARKDOWN,
                'questions' => [
                    ['Apa fungsi transition?', 'Menghaluskan perubahan property antar-keadaan', 'Menyusun tabel database', 'Memilih elemen HTML', 'transition menginterpolasi perubahan dari satu keadaan ke keadaan lain.'],
                    ['Apa yang mendefinisikan tahap animation CSS?', '@keyframes', '@frameset', '@transition-step', '@keyframes mendeskripsikan tahapan animasi.'],
                    ['Property mana yang umumnya ringan untuk animasi sederhana?', 'transform dan opacity', 'width dan height selalu', 'margin semua sisi', 'transform dan opacity sering dapat dianimasikan tanpa layout ulang penuh.'],
                    ['Apa tujuan prefers-reduced-motion?', 'Menghormati preferensi pengguna untuk mengurangi gerakan', 'Mengurangi ukuran font', 'Mematikan warna', 'Media feature ini mencerminkan preferensi pengurangan gerakan.'],
                    ['Kapan transition biasanya berjalan?', 'Saat nilai property berubah antar-keadaan', 'Hanya saat dokumen diunduh', 'Setiap kali database berubah', 'Transition bekerja ketika nilai property yang didukung berubah.'],
                    ['Apa risiko animasi berlebihan?', 'Mengganggu kenyamanan dan aksesibilitas', 'Membuat selector class lebih spesifik', 'Menghapus semua metadata', 'Gerakan berlebihan dapat mengganggu sebagian pengguna.'],
                    ['Pseudo-class yang sering memicu keadaan interaksi mouse adalah?', ':hover', ':table', ':image', ':hover mencocokkan elemen yang diarahkan pointer.'],
                    ['Apa yang sebaiknya tetap jelas ketika reduced motion aktif?', 'Keadaan akhir dan status interaksi', 'Hanya durasi animasi', 'Jumlah keyframes', 'Informasi tidak boleh bergantung pada gerakan saja.'],
                    ['Apakah animasi dapat menggantikan feedback teks atau status?', 'Tidak', 'Ya, selalu', 'Ya, khusus pengguna keyboard', 'Status harus disampaikan secara jelas tanpa mengandalkan gerakan saja.'],
                    ['Cara menguji prefers-reduced-motion adalah?', 'Emulasikan preferensi tersebut di pengaturan sistem atau DevTools', 'Hapus stylesheet', 'Gunakan selector ID baru', 'Browser dan DevTools menyediakan pengujian preferensi media.'],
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
            ['Apa tugas utama CSS?', 'Mengatur presentasi dokumen', 'Menyimpan data transaksi', 'Menentukan isi semantik saja', 'CSS mengatur visual dan layout.'],
            ['Bagaimana menghubungkan CSS eksternal?', 'link rel="stylesheet" dengan href', 'img dengan src', 'form dengan action', 'link rel stylesheet memuat CSS.'],
            ['Selector .menu memilih?', 'Elemen ber-class menu', 'Elemen id menu', 'Semua tag menu', 'Titik menunjukkan selector class.'],
            ['Selector #utama memilih atribut?', 'id="utama"', 'class="utama"', 'name="utama"', 'Tanda pagar memilih id.'],
            ['Apa specificity lebih tinggi antara elemen p dan class .intro?', '.intro', 'p', 'Selalu sama', 'Selector class lebih spesifik daripada selector elemen.'],
            ['Property untuk warna teks adalah?', 'color', 'background-color', 'font-family', 'color menetapkan warna foreground.'],
            ['Cara memakai token warna CSS adalah?', 'var(--warna)', 'use(--warna)', 'token(--warna)', 'var() membaca custom property.'],
            ['Apa yang harus dipastikan pada warna teks dan latar?', 'Kontras yang memadai', 'Nama file sama', 'Selector harus ID', 'Kontras mendukung keterbacaan.'],
            ['Property untuk keluarga huruf adalah?', 'font-family', 'font-weight', 'line-height', 'font-family menentukan jenis huruf.'],
            ['Unit rem mengacu pada?', 'Ukuran font root', 'Lebar elemen parent', 'Tinggi gambar', 'rem relatif terhadap ukuran font root.'],
            ['Urutan box model dari dalam ke luar?', 'Content, padding, border, margin', 'Border, content, margin, padding', 'Margin, border, content, padding', 'Box model bergerak dari content ke margin.'],
            ['border-box memasukkan apa dalam width?', 'Content, padding, dan border', 'Margin saja', 'Margin dan shadow', 'border-box memasukkan padding dan border.'],
            ['Flexbox paling sesuai untuk layout?', 'Satu dimensi', 'Dua dimensi penuh', 'Metadata dokumen', 'Flexbox bekerja pada satu sumbu utama.'],
            ['Property Flexbox untuk cross-axis alignment adalah?', 'align-items', 'justify-content', 'flex-direction', 'align-items mengatur sumbu silang.'],
            ['Grid menyediakan layout pada?', 'Baris dan kolom', 'Hanya alur teks', 'Hanya satu baris', 'Grid mengelola dua dimensi.'],
            ['Apa arti unit fr pada Grid?', 'Bagian ruang tersisa', 'Ukuran font', 'Rasio gambar', 'fr mendistribusikan ruang bebas.'],
            ['Apa acuan umum position: fixed?', 'Viewport', 'Baris teks', 'Selector class', 'fixed biasanya mengacu pada viewport.'],
            ['Apa cara memilih breakpoint responsif?', 'Berdasarkan kebutuhan konten', 'Berdasarkan nama perangkat saja', 'Selalu pada 320 px', 'Breakpoint mengikuti titik ketika konten perlu berubah.'],
            ['Apa fungsi @media (prefers-reduced-motion: reduce)?', 'Mengurangi animasi sesuai preferensi pengguna', 'Mengubah ukuran layar', 'Memuat font sistem', 'Media feature mendeteksi preferensi gerakan rendah.'],
            ['Property yang umum dianimasikan secara ringan adalah?', 'transform', 'margin semua sisi', 'width setiap frame', 'transform sering menghindari layout recalculation.'],
        ];
    }
}
