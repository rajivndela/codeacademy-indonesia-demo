<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class HtmlFundamentalsSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'html-fundamental')->first();
        $instructor = User::whereHas('role', fn ($query) => $query->where('name', 'instruktur'))
            ->orderBy('id')
            ->first();

        if (! $category || ! $instructor) {
            throw new RuntimeException('Jalankan seeder role dan kategori sebelum kurikulum HTML.');
        }

        $chapters = $this->chapters();
        $course = Course::updateOrCreate(
            ['slug' => 'html-fundamental-dari-nol'],
            [
                'category_id' => $category->id,
                'instructor_id' => $instructor->id,
                'title' => 'HTML Fundamental dari Nol',
                'description' => 'Kurikulum HTML pemula dari struktur dokumen hingga aksesibilitas, SEO dasar, dan proyek portofolio.',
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
                    'title' => $chapter['module_title'] ?? $chapter['title'],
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
                    'title' => $sortOrder === 1
                        ? 'Kuis HTML Dasar'
                        : sprintf('Bab %02d - Kuis %s', $sortOrder, $chapter['short_title']),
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

        $finalExam = Quiz::firstOrCreate(
            ['course_id' => $course->id, 'title' => 'Ujian Akhir HTML Fundamental'],
            [
                'description' => 'Ujian komprehensif untuk mengukur pemahaman seluruh bab HTML Fundamental.',
                'type' => 'exam',
                'duration_minutes' => 45,
                'passing_grade' => 75,
                'attempt_limit' => 2,
                'shuffle_questions' => true,
            ],
        );
        $this->seedQuestions($finalExam, $this->finalExamQuestions());

        Assignment::updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Proyek Akhir: Website Portofolio'],
            [
                'created_by' => $instructor->id,
                'description' => <<<'PROJECT'
Tujuan: membangun website portofolio statis yang mudah dinavigasi dan dapat digunakan dengan teknologi bantu.

Persyaratan:
1. Buat halaman profil dengan judul utama, biografi, dan navigasi yang jelas.
2. Tampilkan minimal tiga proyek dalam struktur HTML semantik.
3. Sertakan gambar yang memiliki teks alternatif sesuai konteks.
4. Tambahkan bagian kontak dengan tautan yang deskriptif.
5. Pastikan dokumen memiliki doctype, lang, title, dan metadata UTF-8.

Langkah: rancang struktur halaman; buat dokumen HTML; periksa hierarki heading dan tautan; uji navigasi keyboard; validasi markup; kemas berkas sumber ke dalam ZIP.

Tools: editor teks, browser modern, dan validator HTML daring.

Rubrik (100 poin): struktur dan semantik 30; kelengkapan konten 20; aksesibilitas 20; navigasi 15; kerapian dan validitas 15.

Pengumpulan: unggah ZIP berisi berkas HTML, aset yang digunakan, dan README singkat. Instruktur menilai hasil dan memberi feedback melalui halaman pengumpulan tugas.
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
                foreach ([
                    [$correct, true],
                    [$wrongOne, false],
                    [$wrongTwo, false],
                ] as [$optionText, $isCorrect]) {
                    $question->options()->create([
                        'option_text' => $optionText,
                        'is_correct' => $isCorrect,
                    ]);
                }
            }
        }
    }

    /**
     * @return array<int, array{string, string, string, string, string}>
     */
    private function finalExamQuestions(): array
    {
        return [
            ['Untuk apa HTML terutama digunakan?', 'Menyusun struktur dan makna konten web', 'Menjalankan query database', 'Mengatur proses sistem operasi', 'HTML adalah bahasa markup untuk dokumen web.'],
            ['Deklarasi apa yang mengaktifkan mode standar HTML?', '<!doctype html>', '<html mode="strict">', '<meta standard="true">', 'Doctype memberi tahu browser memakai mode standar.'],
            ['Atribut apa yang menyatakan bahasa utama dokumen?', 'lang pada elemen html', 'charset pada elemen body', 'locale pada elemen title', 'lang menjelaskan bahasa dokumen.'],
            ['Elemen manakah yang menentukan judul tab?', 'title', 'header', 'caption', 'title di head menentukan judul dokumen.'],
            ['Heading tingkat pertama ditulis menggunakan?', '<h1>', '<heading level="1">', '<p class="title">', 'h1 adalah elemen heading tingkat pertama.'],
            ['Elemen yang tepat untuk satu paragraf adalah?', '<p>', '<para>', '<text>', 'p merepresentasikan paragraf.'],
            ['Untuk apa strong digunakan?', 'Menandai kepentingan kuat', 'Membuat teks kecil', 'Membuat tautan eksternal', 'strong memberi makna penting yang kuat.'],
            ['Elemen yang tepat untuk menandai potongan kode adalah?', 'code', 'kbd', 'mark', 'code menandai fragmen kode.'],
            ['Atribut a yang menunjuk tujuan tautan adalah?', 'href', 'src', 'alt', 'href menyimpan alamat tujuan.'],
            ['Atribut img untuk teks alternatif adalah?', 'alt', 'title', 'name', 'alt menyediakan alternatif tekstual gambar.'],
            ['Jenis daftar untuk langkah yang berurutan adalah?', 'ol', 'ul', 'dl', 'ol adalah daftar berurutan.'],
            ['Elemen yang mewakili sel header tabel adalah?', 'th', 'td', 'tr', 'th menandai sel header.'],
            ['Agar label terhubung ke input, pasangan atributnya adalah?', 'for pada label dan id pada input', 'href pada label dan name pada input', 'src pada label dan value pada input', 'Nilai for harus sama dengan id kontrol.'],
            ['Atribut input yang menjadi kunci data form adalah?', 'name', 'class', 'style', 'name memberi nama nilai yang dikirim.'],
            ['Apa yang menandai landmark konten utama?', 'main', 'aside', 'small', 'main mewakili konten dominan halaman.'],
            ['Elemen yang tepat untuk tautan navigasi adalah?', 'nav', 'figure', 'footer saja', 'nav menandai bagian navigasi.'],
            ['Kontrol video bawaan ditampilkan dengan atribut?', 'controls', 'required', 'scope', 'controls menampilkan kontrol media native.'],
            ['Elemen untuk keterangan gambar dalam figure adalah?', 'figcaption', 'caption', 'legend', 'figcaption memberi keterangan kepada figure.'],
            ['Apa yang membantu browser mengenali karakter Indonesia dengan benar?', 'meta charset="UTF-8"', 'meta viewport saja', 'atribut alt pada body', 'UTF-8 mendukung karakter berbagai bahasa.'],
            ['Apakah metadata SEO menjamin posisi tertentu di hasil pencarian?', 'Tidak', 'Ya, jika title memakai huruf besar', 'Ya, jika ada sepuluh heading', 'SEO tidak memiliki jaminan ranking dari metadata semata.'],
        ];
    }

    /**
     * Each chapter has original instructional content and a ten-question quiz.
     *
     * @return array<int, array{title: string, short_title: string, slug: string, description: string, duration: int, content: string, questions: array<int, array{string, string, string, string, string}>}>
     */
    private function chapters(): array
    {
        return [
            [
                'title' => 'Pengenalan HTML',
                'module_title' => 'Dasar-dasar HTML',
                'short_title' => 'Pengenalan HTML',
                'slug' => 'pengenalan-html',
                'description' => 'Memahami fungsi HTML, elemen, tag, atribut, dan cara browser membaca dokumen.',
                'duration' => 25,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Setelah bab ini, Anda dapat menjelaskan peran HTML, membedakan tag dan elemen, serta membuat halaman HTML sederhana.

**Prasyarat:** dapat membuka editor teks dan menyimpan berkas. **Estimasi:** 25 menit.

## Pengantar dan konsep
HTML (HyperText Markup Language) adalah bahasa markup untuk memberi struktur dan makna pada konten web. HTML bukan bahasa pemrograman: ia tidak menjalankan percabangan atau perulangan. Browser membaca elemen HTML, membentuk Document Object Model (DOM), lalu menampilkan teks, tautan, gambar, dan kontrol halaman.

Tag ditulis dengan tanda kurung sudut. Sebagian besar elemen memiliki tag pembuka dan penutup, misalnya `<p>Isi paragraf</p>`. Pasangan tag beserta kontennya disebut elemen. Tag pembuka dapat memiliki atribut, seperti `href` pada tautan. Ada juga elemen kosong, seperti `img`, yang tidak membungkus konten.

## Contoh dan pembahasan
```html
<h1>Belajar HTML</h1>
<p>Ini halaman web pertama saya.</p>
<a href="https://example.com">Baca referensi</a>
```
`h1` memberi struktur judul utama, `p` menandai paragraf, dan `a` membuat tautan. Nilai `href` adalah atribut yang menentukan tujuan tautan.

## Latihan praktik
Buat berkas `index.html`, tulis judul utama dan dua paragraf tentang tujuan belajar Anda, lalu buka berkas itu di browser. Ubah satu kalimat dan muat ulang halaman.

## Tugas mandiri
Tuliskan halaman perkenalan singkat berisi nama, minat, dan satu tautan ke sumber belajar yang tepercaya. Periksa apakah browser menampilkan semua elemen.

## Ringkasan dan referensi
HTML menyusun konten dengan elemen bermakna; browser mengubah dokumen menjadi tampilan. Referensi: MDN Web Docs, "HTML: HyperText Markup Language".
MARKDOWN,
                'questions' => [
                    ['Apa tujuan utama HTML?', 'Menyusun struktur dan makna konten web', 'Mengelola koneksi database', 'Mengatur proses kompilasi server', 'HTML adalah markup untuk struktur dan makna konten.'],
                    ['Apa yang dilakukan browser terhadap dokumen HTML?', 'Membaca dokumen dan membentuk tampilan serta DOM', 'Mengubah HTML menjadi tabel SQL', 'Menghapus semua atribut', 'Browser mem-parsing HTML menjadi DOM dan merender tampilan.'],
                    ['Elemen HTML manakah yang digunakan sebagai judul utama halaman?', 'h1', 'p', 'div', 'Elemen h1 merepresentasikan judul utama halaman.'],
                    ['Apa fungsi atribut href pada elemen a?', 'Menentukan tujuan tautan', 'Mengubah ukuran huruf', 'Menentukan warna latar', 'href menyimpan alamat tujuan tautan.'],
                    ['Apakah HTML merupakan bahasa pemrograman?', 'Tidak, HTML adalah bahasa markup', 'Ya, karena menjalankan perulangan', 'Ya, karena mengelola memori', 'HTML memberi struktur, bukan instruksi komputasi seperti bahasa pemrograman.'],
                    ['Elemen manakah yang umum dipakai untuk paragraf?', '<p>', '<img>', '<meta>', 'Elemen p menandai paragraf.'],
                    ['Tanda apa yang membatasi nama tag HTML?', 'Kurung sudut', 'Kurung kurawal', 'Tanda persen', 'Nama tag ditulis di antara tanda kurung sudut.'],
                    ['Apa yang dimaksud DOM?', 'Representasi dokumen yang dapat dibaca dan dimanipulasi browser', 'Nama format gambar', 'Server database', 'DOM adalah model objek dari dokumen.'],
                    ['Manakah contoh elemen kosong yang tidak membungkus teks?', '<img>', '<p>', '<article>', 'img adalah elemen void; ia tidak memiliki konten dan tag penutup pasangan.'],
                    ['Cara sederhana menguji berkas HTML lokal adalah?', 'Membukanya dengan browser', 'Mengimpor ke spreadsheet', 'Menjalankan perintah SQL', 'Browser dapat membuka berkas HTML lokal secara langsung.'],
                ],
            ],
            [
                'title' => 'Struktur Dokumen HTML',
                'short_title' => 'Struktur Dokumen',
                'slug' => 'struktur-dokumen-html',
                'description' => 'Menyusun doctype, elemen html, head, metadata, dan body secara benar.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Anda akan dapat membuat kerangka dokumen HTML yang valid, membedakan metadata dari konten halaman, dan menetapkan judul tab.

**Prasyarat:** memahami tag dan elemen pada bab sebelumnya. **Estimasi:** 30 menit.

## Pengantar dan subbab
Dokumen HTML modern dimulai dengan `<!doctype html>`, yang memberi tahu browser untuk memakai mode standar HTML. Elemen akar `html` membungkus seluruh dokumen. Atribut `lang` menyatakan bahasa utama agar teknologi bantu dan mesin pencari dapat menafsirkannya.

Bagian `head` berisi metadata yang tidak menjadi isi utama halaman: encoding karakter, viewport untuk layar responsif, judul tab, dan deskripsi. Bagian `body` berisi konten yang dilihat pengguna. `meta charset="UTF-8"` mencegah karakter Indonesia seperti "belajar" tampil sebagai simbol yang salah.

## Contoh dan pembahasan
```html
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portofolio Saya</title>
</head>
<body>
  <h1>Halo, saya Rani</h1>
</body>
</html>
```
Doctype berada di awal; `lang` di elemen akar; metadata dan `title` berada di `head`; konten halaman berada di `body`.

## Latihan dan tugas
Buat kerangka dokumen dengan bahasa Indonesia, judul tab yang spesifik, dan satu heading pada body. Ubah ukuran jendela browser untuk memastikan halaman tetap terbaca.

## Ringkasan dan referensi
Pisahkan metadata di `head` dari konten di `body`, dan selalu nyatakan bahasa dokumen. Referensi: WHATWG HTML Living Standard, bagian document metadata.
MARKDOWN,
                'questions' => [
                    ['Apa fungsi deklarasi <!doctype html>?', 'Mengaktifkan mode standar HTML modern', 'Membuat heading otomatis', 'Memuat stylesheet eksternal', 'Doctype memberi tahu browser agar merender dokumen dalam mode standar.'],
                    ['Elemen mana yang membungkus seluruh dokumen HTML?', '<html>', '<head>', '<main>', 'html adalah elemen akar dokumen.'],
                    ['Atribut apa yang menyatakan bahasa utama halaman berbahasa Indonesia?', 'lang="id"', 'charset="id"', 'locale="html"', 'Atribut lang pada elemen html menyatakan bahasa dokumen.'],
                    ['Konten apa yang biasanya ditempatkan di head?', 'Metadata dan judul dokumen', 'Semua paragraf utama', 'Tombol interaktif halaman', 'head memuat metadata dan referensi sumber daya.'],
                    ['Di mana konten utama yang terlihat ditempatkan?', 'body', 'meta', 'title', 'Konten yang ditampilkan berada dalam body.'],
                    ['Apa manfaat meta charset="UTF-8"?', 'Mendukung pengodean karakter yang luas termasuk teks Indonesia', 'Membuat halaman otomatis aman', 'Mengatur ukuran layar', 'UTF-8 mencegah banyak masalah pengodean karakter.'],
                    ['Apa fungsi meta viewport pada halaman responsif?', 'Mengatur viewport perangkat agar layout mengikuti lebar layar', 'Mengganti bahasa browser', 'Menyimpan kata sandi', 'Viewport mengatur skala dan lebar layout pada perangkat.'],
                    ['Elemen mana yang menentukan teks pada tab browser?', 'title', 'footer', 'label', 'Elemen title di head menentukan judul dokumen.'],
                    ['Urutan dasar dokumen yang benar adalah?', 'doctype, html, head, body', 'body, doctype, title, html', 'head, body, doctype, html', 'Dokumen dimulai dengan doctype, lalu akar html berisi head dan body.'],
                    ['Mengapa atribut lang penting?', 'Membantu teknologi bantu dan mesin pencari mengenali bahasa', 'Membuat semua gambar lebih kecil', 'Mengaktifkan JavaScript', 'Atribut bahasa membantu pelafalan screen reader dan pemrosesan konten.'],
                ],
            ],
            [
                'title' => 'Heading dan Paragraph',
                'short_title' => 'Heading dan Paragraf',
                'slug' => 'heading-dan-paragraph',
                'description' => 'Membuat hierarki judul yang logis dan paragraf yang mudah dibaca.',
                'duration' => 25,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Gunakan heading untuk membangun hierarki topik dan paragraf untuk mengelompokkan gagasan.

**Prasyarat:** kerangka dokumen HTML. **Estimasi:** 25 menit.

## Teori dan subbab
HTML menyediakan heading dari `h1` sampai `h6`. Angka menunjukkan tingkat hierarki, bukan ukuran visual yang harus dipilih berdasarkan tampilannya. Biasanya halaman memiliki satu judul utama `h1`, lalu bagian utama memakai `h2`, dan subbagian memakai `h3`. Jangan melompat tingkat hanya untuk memperoleh teks yang lebih kecil; ukuran visual dapat diatur dengan CSS.

Elemen `p` mewakili paragraf. Browser mengatur jarak paragraf secara bawaan, tetapi struktur tetap penting bagi pembaca layar dan mesin pencari. Gunakan heading yang mendeskripsikan isi di bawahnya, bukan heading kosong untuk membuat jarak.

## Contoh kode
```html
<h1>Panduan Memulai Coding</h1>
<p>Mulailah dari tujuan kecil dan latihan rutin.</p>
<h2>Memilih bahasa pertama</h2>
<p>Untuk membuat halaman web, mulailah dari HTML.</p>
<h3>Siapkan berkas</h3>
<p>Buat berkas bernama index.html.</p>
```
Setiap heading membuat struktur bagian; paragraf memuat penjelasan bagian tersebut.

## Praktik, tugas, ringkasan
Buat artikel pendek dengan satu `h1`, dua `h2`, dan sedikitnya dua paragraf di setiap bagian. Pastikan heading tetap masuk akal saat dibaca tanpa melihat ukuran font.

Referensi: MDN Web Docs, "Headings and paragraphs".
MARKDOWN,
                'questions' => [
                    ['Berapa tingkat heading standar yang disediakan HTML?', 'Enam, dari h1 sampai h6', 'Empat, dari h1 sampai h4', 'Delapan, dari h1 sampai h8', 'HTML menyediakan h1 hingga h6.'],
                    ['Apa yang ditunjukkan angka pada h2 dibanding h3?', 'Tingkat hierarki konten', 'Ukuran file HTML', 'Jumlah paragraf', 'Angka heading menunjukkan tingkat struktur.'],
                    ['Elemen mana yang tepat untuk paragraf?', '<p>', '<h2>', '<br>', 'p menandai satu paragraf.'],
                    ['Mengapa heading tidak dipilih hanya berdasarkan ukurannya?', 'Karena heading menyampaikan hierarki semantik', 'Karena heading tidak bisa diubah', 'Karena browser tidak menampilkan heading', 'Penampilan dapat diatur dengan CSS; heading mendeskripsikan struktur.'],
                    ['Pola hierarki yang wajar setelah h1 untuk bagian utama adalah?', 'h2', 'h5', 'h6', 'Bagian utama berada satu tingkat di bawah judul halaman.'],
                    ['Apa kegunaan satu judul utama yang jelas?', 'Menjelaskan topik utama halaman', 'Menggantikan seluruh paragraf', 'Memuat metadata viewport', 'h1 biasanya menyatakan topik utama dokumen.'],
                    ['Apa praktik yang sebaiknya dihindari?', 'Memakai heading hanya untuk memperbesar atau mengecilkan teks', 'Menggunakan h2 untuk bagian', 'Menulis paragraf dalam p', 'Heading harus menyatakan struktur, bukan dekorasi.'],
                    ['Untuk membuat jarak visual antarbagian sebaiknya gunakan?', 'CSS', 'Menambahkan heading kosong', 'Mengulang karakter spasi', 'CSS mengatur jarak tanpa merusak struktur semantik.'],
                    ['Apa manfaat paragraf yang terpisah dengan p?', 'Mengelompokkan gagasan dan membantu pembacaan', 'Membuat semua teks menjadi tautan', 'Menonaktifkan style browser', 'Elemen p menyatakan blok paragraf yang bermakna.'],
                    ['Heading yang paling tepat untuk subbagian dari h2 adalah?', 'h3', 'h1', 'h6 selalu', 'Subbagian h2 secara logis menggunakan h3.'],
                ],
            ],
            [
                'title' => 'Text Formatting',
                'short_title' => 'Pemformatan Teks',
                'slug' => 'text-formatting-html',
                'description' => 'Memilih elemen teks berdasarkan makna, bukan semata-mata tampilan.',
                'duration' => 25,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Pilih elemen pemformatan yang sesuai dengan arti konten, termasuk penekanan, kutipan, kode, dan teks yang dihapus.

**Prasyarat:** heading dan paragraf. **Estimasi:** 25 menit.

## Teori dan contoh
Gunakan `strong` untuk kepentingan atau urgensi yang kuat dan `em` untuk penekanan. Keduanya memiliki makna semantik dan biasanya tampak tebal atau miring secara bawaan. `b` dan `i` hanya mengubah perhatian atau gaya tanpa menyatakan penekanan yang sama. Pilih elemen sesuai maksud.

`code` menandai potongan kode, sedangkan `pre` mempertahankan spasi dan baris pada blok kode. `blockquote` menandai kutipan panjang; `q` untuk kutipan pendek. `del` menunjukkan bagian yang dihapus dan `ins` bagian yang ditambahkan. Tampilan bukan pengganti makna: CSS dapat mengubah tampilannya.

```html
<p><strong>Penting:</strong> simpan perubahan sebelum menutup editor.</p>
<p>Tekan <kbd>Ctrl</kbd> + <kbd>S</kbd> untuk menyimpan.</p>
<pre><code>const pesan = "Halo";
console.log(pesan);</code></pre>
```
`strong` menekankan peringatan, `kbd` menandai input papan ketik, dan `pre` menjaga format kode.

## Latihan dan ringkasan
Tulis instruksi singkat yang memuat satu peringatan penting, satu tombol keyboard, dan satu baris kode. Gunakan elemen semantik yang tepat, lalu jelaskan alasannya.

Referensi: MDN Web Docs, "Text-level semantics".
MARKDOWN,
                'questions' => [
                    ['Elemen mana yang menandai kepentingan kuat?', 'strong', 'span', 'small', 'strong memberi makna penting yang kuat.'],
                    ['Kapan em paling sesuai?', 'Saat kata atau frasa perlu diberi penekanan', 'Untuk menyisipkan gambar', 'Untuk membuat tabel', 'em menyatakan penekanan pada teks.'],
                    ['Apa fungsi code?', 'Menandai potongan kode komputer', 'Membuat form terkirim', 'Membuat heading utama', 'code adalah elemen semantik untuk fragmen kode.'],
                    ['Mengapa blok kode sering memakai pre bersama code?', 'pre mempertahankan spasi dan baris; code menandai kode', 'pre membuat tautan otomatis', 'code mengatur warna latar halaman', 'Keduanya memberi format blok dan makna kode.'],
                    ['Elemen mana yang cocok untuk input papan ketik?', 'kbd', 'mark', 'cite', 'kbd menandai input keyboard.'],
                    ['Apa arti semantik del?', 'Teks yang dihapus dari dokumen', 'Teks yang wajib ditebalkan', 'Teks tautan eksternal', 'del menunjukkan konten yang dihapus.'],
                    ['Apa perbedaan utama strong dan b?', 'strong menyatakan kepentingan; b menarik perhatian tanpa penekanan yang sama', 'b menyisipkan gambar; strong membuat tabel', 'Tidak ada elemen bernama b', 'Elemen semantik dipilih berdasarkan makna, bukan tampilan.'],
                    ['Elemen mana yang sesuai untuk kutipan panjang?', 'blockquote', 'q', 'abbr', 'blockquote menandai kutipan blok.'],
                    ['Mana cara yang baik untuk mengubah tampilan teks?', 'Menggunakan CSS sambil mempertahankan elemen bermakna', 'Mengganti semua elemen menjadi div', 'Menghapus struktur HTML', 'CSS mengontrol presentasi; HTML menyatakan struktur dan makna.'],
                    ['Elemen ins biasanya menandai?', 'Teks yang ditambahkan', 'Teks yang dihapus', 'Nama file gambar', 'ins menyatakan konten yang ditambahkan.'],
                ],
            ],
            [
                'title' => 'Link dan Image',
                'short_title' => 'Tautan dan Gambar',
                'slug' => 'link-dan-image',
                'description' => 'Membuat tautan yang jelas serta gambar dengan teks alternatif yang bermanfaat.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Buat tautan internal dan eksternal yang bermakna serta menyisipkan gambar dengan alternatif teks yang sesuai.

**Prasyarat:** struktur dokumen dan atribut HTML. **Estimasi:** 30 menit.

## Teori dan subbab
Elemen `a` dengan `href` membuat tautan. Teks tautan sebaiknya menyebut tujuan, bukan hanya "klik di sini". Alamat relatif menunjuk berkas dalam situs, sedangkan URL absolut memuat protokol dan domain. Untuk tautan yang membuka tab baru, gunakan `target="_blank"` bersama `rel="noopener"` agar konteks pembuka terlindungi.

Elemen `img` memakai `src` untuk sumber gambar dan `alt` untuk pengganti tekstual. Tulis alt yang menyampaikan informasi penting gambar. Untuk gambar dekoratif yang tidak menambah informasi, gunakan `alt=""`. Tambahkan `width` dan `height` bila ukuran intrinsik diketahui untuk membantu browser menyiapkan ruang.

```html
<a href="/tentang">Baca tentang platform</a>
<img src="logo.png" alt="Logo CodeAcademy Indonesia" width="160" height="80">
```
Tautan menjelaskan tujuan; gambar memiliki alternatif teks dan ukuran untuk layout.

## Latihan dan tugas
Buat halaman profil dengan tautan ke halaman kontak serta satu foto berlisensi yang sesuai. Beri alt yang menjelaskan isi foto, bukan nama berkasnya.

## Ringkasan dan referensi
Tautan yang jelas membantu navigasi; alt yang tepat membuat informasi gambar dapat diakses. Referensi: MDN Web Docs, "Creating hyperlinks" dan "Images in HTML".
MARKDOWN,
                'questions' => [
                    ['Atribut apa yang menetapkan alamat tujuan pada a?', 'href', 'src', 'alt', 'href menentukan alamat tujuan tautan.'],
                    ['Atribut apa yang menetapkan berkas sumber gambar?', 'src', 'href', 'target', 'src menunjuk sumber gambar.'],
                    ['Untuk apa alt pada gambar informatif?', 'Memberi pengganti tekstual yang menyampaikan informasi gambar', 'Mengubah resolusi file', 'Menentukan tautan tujuan', 'alt membantu pengguna yang tidak melihat gambar memahami informasinya.'],
                    ['Bagaimana menandai gambar dekoratif yang tidak menambah informasi?', 'Gunakan alt kosong: alt=""', 'Hapus atribut src', 'Isi alt dengan nama file acak', 'Alt kosong memberi tahu teknologi bantu agar gambar dekoratif dilewati.'],
                    ['Apa yang sebaiknya ditulis sebagai teks tautan?', 'Deskripsi singkat tentang tujuan tautan', 'Selalu "klik di sini"', 'URL mentah yang panjang', 'Teks tautan deskriptif memberi konteks tanpa membaca sekitarnya.'],
                    ['Apa risiko target="_blank" tanpa rel yang sesuai?', 'Tab baru dapat memperoleh akses ke konteks pembuka di browser lama', 'Gambar menjadi buram', 'Tautan berubah menjadi formulir', 'noopener mencegah tab baru mengakses window.opener.'],
                    ['Apa yang dimaksud alamat relatif?', 'Alamat yang dihitung dari lokasi dokumen saat ini', 'Alamat yang selalu berisi protokol dan domain', 'Alamat email', 'Alamat relatif menggunakan lokasi halaman sebagai titik awal.'],
                    ['Mengapa width dan height gambar dapat membantu layout?', 'Browser dapat menyediakan ruang gambar sebelum file selesai dimuat', 'Mereka mengubah alt otomatis', 'Mereka mengenkripsi gambar', 'Dimensi membantu mengurangi pergeseran layout.'],
                    ['Elemen yang tepat untuk tautan navigasi adalah?', 'a dengan href', 'img dengan src', 'p dengan alt', 'Tautan dibuat menggunakan elemen a dan href.'],
                    ['Alt untuk foto informatif yang baik seharusnya?', 'Menjelaskan informasi yang relevan dari foto', 'Mengulang kata "gambar"', 'Dikosongkan untuk semua foto', 'Alternatif teks bergantung pada tujuan dan informasi gambar.'],
                ],
            ],
            [
                'title' => 'List dan Table',
                'short_title' => 'Daftar dan Tabel',
                'slug' => 'list-dan-table',
                'description' => 'Menyajikan kumpulan item dan data tabular dengan struktur yang dapat dipahami.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Gunakan daftar berurutan atau tidak berurutan, serta tabel dengan header yang terhubung ke data.

**Prasyarat:** elemen teks dan struktur dokumen. **Estimasi:** 30 menit.

## Teori dan contoh
`ul` digunakan untuk kumpulan item yang urutannya tidak penting; `ol` untuk langkah atau peringkat yang urutannya bermakna. Setiap item ditulis dalam `li`. Jangan memakai daftar hanya untuk membuat indentasi.

Tabel `table` menyajikan data yang memang memiliki hubungan baris-kolom. Gunakan `caption` untuk judul, `thead` dan `tbody` untuk kelompok baris, `th` untuk header, serta `td` untuk sel data. Atribut `scope="col"` atau `scope="row"` membantu teknologi bantu mengaitkan header dengan sel.

```html
<ol><li>Buat berkas</li><li>Tulis HTML</li><li>Buka di browser</li></ol>
<table>
  <caption>Durasi belajar</caption>
  <thead><tr><th scope="col">Bab</th><th scope="col">Menit</th></tr></thead>
  <tbody><tr><td>HTML</td><td>30</td></tr></tbody>
</table>
```

## Latihan, tugas, ringkasan
Buat daftar perlengkapan belajar dan tabel jadwal mingguan. Beri caption dan header kolom yang jelas; jangan gunakan tabel untuk mengatur layout halaman.

Referensi: MDN Web Docs, "HTML tables" dan "Lists".
MARKDOWN,
                'questions' => [
                    ['Elemen yang tepat untuk daftar tanpa urutan penting?', 'ul', 'ol', 'table', 'ul menyatakan daftar tidak berurutan.'],
                    ['Kapan ol lebih sesuai dari ul?', 'Saat urutan item memiliki arti', 'Saat membuat gambar', 'Saat menambahkan metadata', 'ol adalah daftar berurutan.'],
                    ['Elemen untuk setiap item daftar adalah?', 'li', 'td', 'th', 'li menjadi anak daftar ul atau ol.'],
                    ['Untuk apa tabel HTML digunakan?', 'Menyajikan data tabular dengan hubungan baris dan kolom', 'Mengatur seluruh layout halaman', 'Membuat menu dropdown', 'Tabel semantik digunakan untuk data tabular.'],
                    ['Elemen mana yang memberi judul pada tabel?', 'caption', 'label', 'summary', 'caption menyediakan judul tabel.'],
                    ['Elemen mana yang cocok untuk header kolom?', 'th', 'td', 'li', 'th menandai sel header.'],
                    ['Apa fungsi scope="col" pada th?', 'Menyatakan header berlaku untuk kolom', 'Menggabungkan semua kolom', 'Membuat sel tersembunyi', 'scope menjelaskan cakupan header kepada teknologi bantu.'],
                    ['Manakah elemen yang mengelompokkan baris isi tabel?', 'tbody', 'thead', 'tfoot saja', 'tbody mengelompokkan baris utama tabel.'],
                    ['Praktik tabel yang sebaiknya dihindari?', 'Memakai tabel untuk mengatur layout halaman', 'Menggunakan caption', 'Menandai header dengan th', 'Tabel layout mengaburkan makna dan menyulitkan aksesibilitas.'],
                    ['Elemen mana yang membungkus baris tabel?', 'tr', 'li', 'section', 'tr merepresentasikan satu baris tabel.'],
                ],
            ],
            [
                'title' => 'Form dan Input',
                'short_title' => 'Form dan Input',
                'slug' => 'form-dan-input',
                'description' => 'Menyusun formulir dengan label, jenis input, validasi bawaan, dan tombol pengiriman.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Buat formulir yang dapat diisi, dapat diakses, dan memakai tipe input sesuai data yang diminta.

**Prasyarat:** elemen HTML dasar. **Estimasi:** 35 menit.

## Teori dan subbab
`form` mengelompokkan kontrol dan menentukan ke mana serta bagaimana data dikirim melalui `action` dan `method`. `label` harus terhubung ke kontrol lewat pasangan `for` dan `id`, atau dengan membungkus kontrol. Atribut `name` menjadi kunci data yang dikirim. Tanpa `name`, nilai kontrol umumnya tidak ikut dikirim.

Pilih tipe input yang tepat: `email`, `password`, `number`, `date`, `checkbox`, atau `radio`. `required`, `min`, dan `maxlength` memberi validasi dasar di browser, tetapi server tetap harus memvalidasi data. `button type="submit"` mengirim form; `type="reset"` menghapus perubahan dan sebaiknya digunakan dengan hati-hati.

```html
<form action="/kontak" method="post">
  <label for="email">Email</label>
  <input id="email" name="email" type="email" required>
  <button type="submit">Kirim</button>
</form>
```
Label terhubung ke input; name menjadi kunci; browser memeriksa format email dan nilai wajib.

## Latihan dan tugas
Buat formulir kontak berisi nama, email, topik, dan pesan. Beri label semua kontrol, tandai kolom wajib, dan uji pengiriman kosong.

## Ringkasan dan referensi
Formulir aksesibel memerlukan label yang terhubung dan nama kontrol; validasi sisi server tetap wajib. Referensi: MDN Web Docs, "Your first form".
MARKDOWN,
                'questions' => [
                    ['Apa fungsi elemen form?', 'Mengelompokkan kontrol dan mengatur pengiriman data', 'Membuat heading', 'Memutar video', 'form menampung kontrol yang dikirim sebagai satu kesatuan.'],
                    ['Apa fungsi atribut name pada input?', 'Menjadi nama kunci nilai yang dikirim', 'Mengatur warna input', 'Membuat label terlihat', 'name menentukan kunci data form.'],
                    ['Bagaimana menghubungkan label dengan input?', 'Samakan nilai label for dengan input id', 'Samakan name label dan type input', 'Gunakan href pada label', 'Atribut for merujuk id kontrol.'],
                    ['Tipe input yang tepat untuk alamat email adalah?', 'email', 'mailbox', 'text-email-address', 'type=email memberi semantik dan validasi format dasar.'],
                    ['Atribut apa yang menandai kontrol wajib diisi?', 'required', 'checked', 'selected', 'required meminta browser memeriksa nilai sebelum submit.'],
                    ['Apakah validasi HTML menggantikan validasi server?', 'Tidak, server tetap wajib memvalidasi', 'Ya, browser selalu aman', 'Ya, jika form memakai POST', 'Permintaan dapat dibuat di luar browser; server harus memvalidasi.'],
                    ['Apa fungsi method pada form?', 'Menentukan metode HTTP untuk mengirim data', 'Menentukan gaya label', 'Mengatur ukuran font', 'method memilih metode pengiriman seperti GET atau POST.'],
                    ['Apa kegunaan type="submit" pada button?', 'Mengirim form', 'Menghapus seluruh data database', 'Membuka gambar', 'Tombol submit memulai pengiriman form.'],
                    ['Agar nilai input terkirim, atribut penting yang tidak boleh dilupakan adalah?', 'name', 'class', 'style', 'Kontrol form perlu name agar nilainya disertakan dengan kunci.'],
                    ['Kapan radio button lebih tepat daripada checkbox?', 'Saat pengguna memilih satu opsi dari satu kelompok', 'Saat pengguna dapat memilih banyak opsi', 'Saat memasukkan paragraf panjang', 'Radio dalam satu grup mewakili pilihan tunggal.'],
                ],
            ],
            [
                'title' => 'Semantic HTML',
                'short_title' => 'Semantic HTML',
                'slug' => 'semantic-html',
                'description' => 'Memilih elemen berdasarkan makna untuk memperjelas struktur dan navigasi halaman.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Bedakan elemen semantik dan generik, lalu susun area halaman dengan elemen yang sesuai.

**Prasyarat:** dokumen, heading, tautan, dan daftar. **Estimasi:** 30 menit.

## Teori dan subbab
Elemen semantik menjelaskan peran konten, bukan hanya tampilannya. `header` adalah pengantar halaman atau bagian; `nav` berisi navigasi utama; `main` memuat konten dominan; `article` mewakili konten mandiri; `section` mengelompokkan topik dengan heading; `aside` berisi informasi terkait; dan `footer` menutup halaman atau bagian.

Gunakan satu `main` yang terlihat untuk konten utama halaman. Jangan mengganti semua elemen dengan `div`: elemen generik tidak memberi landmark atau makna tambahan. Semantik yang baik membuat dokumen lebih mudah dipahami pengguna, mesin pencari, dan teknologi bantu.

```html
<header><h1>Jurnal Belajar</h1></header>
<nav aria-label="Navigasi utama"><a href="/">Beranda</a></nav>
<main><article><h2>Hari pertama</h2><p>Saya belajar HTML.</p></article></main>
<footer><p>Hak cipta 2026</p></footer>
```
Pilih elemen menurut peran; heading tetap membentuk hierarki artikel.

## Praktik dan ringkasan
Rancang struktur halaman artikel dengan navigasi, isi utama, satu artikel, dan informasi penulis. Tuliskan alasan untuk setiap elemen yang dipilih.

Referensi: MDN Web Docs, "Semantic HTML".
MARKDOWN,
                'questions' => [
                    ['Elemen mana yang menandai konten dominan halaman?', 'main', 'aside', 'small', 'main memuat konten utama dokumen.'],
                    ['Kapan article sesuai digunakan?', 'Untuk konten mandiri yang dapat berdiri sendiri', 'Untuk setiap elemen dekoratif', 'Untuk mengganti semua paragraf', 'article cocok untuk konten mandiri seperti artikel atau posting.'],
                    ['Apa peran nav?', 'Mengelompokkan tautan navigasi', 'Menampilkan gambar', 'Menyimpan metadata encoding', 'nav menandai bagian navigasi.'],
                    ['Apa perbedaan umum section dari div?', 'section mengelompokkan konten bertopik dan semantik', 'div selalu menjadi heading', 'section hanya untuk formulir', 'section adalah kelompok konten bertema; div bersifat generik.'],
                    ['Elemen apa yang dapat dipakai untuk konten terkait di samping?', 'aside', 'main', 'h1', 'aside menampung konten pendukung yang terkait.'],
                    ['Mengapa semantik bermanfaat bagi screen reader?', 'Menyediakan landmark dan peran yang dapat dinavigasi', 'Meningkatkan volume audio', 'Membuat gambar otomatis terdeskripsi', 'Landmark membantu navigasi dan pemahaman struktur.'],
                    ['Apa praktik yang baik untuk main?', 'Gunakan satu main yang mewakili konten utama halaman', 'Gunakan main untuk setiap kalimat', 'Sembunyikan main dari semua pengguna', 'Satu landmark utama yang jelas memudahkan navigasi.'],
                    ['Untuk apa header dapat digunakan?', 'Pengantar halaman atau bagian', 'Hanya untuk navigasi footer', 'Mengirimkan form', 'header dapat menjadi pengantar halaman maupun bagian.'],
                    ['Kapan div lebih tepat digunakan?', 'Saat tidak ada elemen semantik yang sesuai', 'Untuk semua judul utama', 'Untuk setiap gambar informatif', 'div adalah kontainer generik saat tidak ada semantik yang cocok.'],
                    ['Elemen mana yang biasanya memuat informasi penutup halaman?', 'footer', 'label', 'figure', 'footer menampung informasi penutup halaman atau bagian.'],
                ],
            ],
            [
                'title' => 'HTML5 dan Media',
                'short_title' => 'HTML5 dan Media',
                'slug' => 'html5-dan-media',
                'description' => 'Menggunakan elemen native untuk gambar ber-caption, audio, video, dan data terstruktur sederhana.',
                'duration' => 30,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Kenali elemen HTML modern untuk media dan gambar ber-caption tanpa mengarang alamat video.

**Prasyarat:** struktur dan elemen semantik. **Estimasi:** 30 menit.

## Teori dan subbab
HTML menyediakan elemen `audio` dan `video` untuk media. Atribut `controls` memberi kontrol pemutar bawaan; `source` dapat menawarkan beberapa format agar browser memilih yang didukung. Sediakan teks fallback bila media tidak dapat diputar dan caption/subtitle yang relevan. Jangan menautkan sumber media yang tidak benar-benar tersedia.

`figure` mengelompokkan media atau ilustrasi yang dirujuk dari konten, sedangkan `figcaption` memberi keterangannya. `time` dapat menandai tanggal atau waktu yang dapat dibaca mesin. Elemen native memberi semantik dan dukungan keyboard lebih baik daripada kontrol buatan yang tidak diuji.

```html
<figure>
  <img src="diagram.png" alt="Diagram alur formulir">
  <figcaption>Alur data dari formulir ke server.</figcaption>
</figure>
<video controls width="640">
  <source src="pelajaran.mp4" type="video/mp4">
  Browser Anda tidak mendukung video ini.
</video>
```
Contoh video hanya bekerja jika berkas `pelajaran.mp4` benar-benar tersedia.

## Latihan dan tugas
Tambahkan ilustrasi lokal dengan caption. Jika memiliki berkas video milik sendiri, uji kontrol keyboard dan sediakan subtitle; jika belum tersedia, jangan memasang URL palsu.

## Ringkasan dan referensi
Utamakan elemen native dan media yang benar-benar tersedia. Referensi: MDN Web Docs, "Video and audio content".
MARKDOWN,
                'questions' => [
                    ['Atribut apa yang menampilkan kontrol pemutar bawaan pada video?', 'controls', 'autoplay-only', 'poster-only', 'controls menyediakan kontrol pemutar native.'],
                    ['Apa fungsi source di dalam video atau audio?', 'Menawarkan sumber media beserta tipe formatnya', 'Membuat judul halaman', 'Menambahkan tabel', 'source memberi browser sumber media yang dapat dipilih.'],
                    ['Apa yang sebaiknya dilakukan bila video belum tersedia?', 'Jangan memasang URL palsu; biarkan sumber belum dikonfigurasi', 'Mengarang URL yang terlihat nyata', 'Mengklaim video sudah dapat diputar', 'Konten harus jujur tentang ketersediaan media.'],
                    ['Elemen apa yang mengelompokkan media dengan keterangannya?', 'figure', 'form', 'nav', 'figure mengelompokkan konten seperti gambar beserta caption.'],
                    ['Elemen untuk keterangan figure adalah?', 'figcaption', 'caption-only', 'legend', 'figcaption memberi keterangan kepada figure.'],
                    ['Apa tujuan caption pada video?', 'Menyediakan teks dialog dan informasi audio yang relevan', 'Mengganti file video', 'Mengubah bitrate otomatis', 'Caption meningkatkan akses ke konten audio/video.'],
                    ['Apa keunggulan kontrol media native?', 'Semantik dan dukungan keyboard bawaan browser', 'Selalu lebih cepat dari semua format', 'Tidak perlu sumber media', 'Kontrol native menyediakan perilaku dasar yang familiar dan dapat diakses.'],
                    ['Elemen mana yang dapat menandai tanggal atau waktu?', 'time', 'date-input-only', 'clock', 'time menyatakan tanggal/waktu dalam format yang dapat dibaca mesin.'],
                    ['Apa manfaat teks fallback di dalam video?', 'Memberi informasi bila browser tidak mendukung pemutar', 'Menambahkan alt pada gambar', 'Mengubah bahasa dokumen', 'Konten fallback tetap memberi pesan jika media tidak dapat diputar.'],
                    ['Sebelum menampilkan video pada kursus, apa yang harus dipastikan?', 'Berkas atau layanan sumber benar-benar tersedia dan diizinkan', 'URL hanya tampak meyakinkan', 'Browser pengguna pasti memiliki codec apa pun', 'Jangan mengklaim media yang tidak tersedia.'],
                ],
            ],
            [
                'title' => 'Accessibility dan SEO Dasar',
                'short_title' => 'Aksesibilitas dan SEO',
                'slug' => 'aksesibilitas-dan-seo-html',
                'description' => 'Meningkatkan akses keyboard, nama kontrol, teks alternatif, dan metadata halaman.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Terapkan HTML yang lebih mudah digunakan dengan keyboard dan teknologi bantu, serta metadata dasar yang deskriptif.

**Prasyarat:** struktur dokumen, heading, tautan, gambar, dan form. **Estimasi:** 35 menit.

## Teori dan subbab
Aksesibilitas dimulai dengan HTML native yang tepat. Gunakan heading berurutan, label yang terhubung ke kontrol, teks tautan yang menjelaskan tujuan, dan alt yang sesuai konteks. Pastikan semua fungsi dapat dijalankan dengan keyboard dan fokus terlihat. Jangan memakai warna sebagai satu-satunya cara menyampaikan status.

SEO dasar tidak menjamin peringkat, tetapi struktur yang jelas membantu mesin pencari memahami halaman. Tulis `title` unik dan deskriptif, `meta name="description"` yang merangkum halaman, satu judul utama yang relevan, tautan yang dapat dirayapi, dan konten asli yang bermanfaat. Metadata Open Graph dapat ditambahkan untuk pratinjau berbagi, tetapi bukan pengganti konten yang baik.

```html
<head>
  <title>Portofolio Rani - Pengembang Web Pemula</title>
  <meta name="description" content="Proyek dan profil Rani sebagai pengembang web pemula.">
</head>
<main>
  <h1>Portofolio Rani</h1>
  <a href="/proyek">Lihat proyek web saya</a>
</main>
```

## Praktik, tugas, ringkasan
Audit halaman portofolio: navigasikan tanpa mouse, periksa label dan alt, lalu pastikan title dan description menggambarkan halaman sebenarnya.

Referensi: W3C WAI, "Introduction to Web Accessibility"; Google Search Central, "SEO Starter Guide".
MARKDOWN,
                'questions' => [
                    ['Apa cara yang tepat memberi nama aksesibel pada input?', 'Hubungkan label dengan input melalui for dan id', 'Gunakan placeholder saja', 'Tambahkan warna pada border', 'Label terhubung memberi nama kontrol yang persisten.'],
                    ['Apa fungsi alt pada gambar informatif?', 'Menyampaikan informasi gambar kepada pengguna yang tidak melihatnya', 'Menaikkan resolusi gambar', 'Mengganti judul halaman', 'Alt adalah alternatif tekstual gambar.'],
                    ['Mengapa fokus keyboard harus terlihat?', 'Agar pengguna keyboard mengetahui posisi interaksi', 'Agar halaman bisa dicetak', 'Agar gambar dimuat lebih cepat', 'Indikator fokus menunjukkan lokasi aktif.'],
                    ['Praktik heading yang membantu aksesibilitas adalah?', 'Membuat hierarki topik yang logis', 'Memilih heading hanya berdasarkan ukuran', 'Menghapus semua heading', 'Hierarki heading membantu navigasi dan pemahaman.'],
                    ['Apa sebaiknya teks tautan jelaskan?', 'Tujuan atau hasil ketika tautan dibuka', 'Warna halaman', 'Nama browser', 'Teks deskriptif membantu pengguna memahami tujuan tautan.'],
                    ['Apa fungsi title yang unik dan deskriptif?', 'Merangkum identitas halaman di tab dan hasil pencarian', 'Menggantikan konten halaman', 'Menentukan password pengguna', 'title mengidentifikasi dokumen.'],
                    ['Meta description yang baik seharusnya?', 'Merangkum isi halaman secara akurat', 'Berisi daftar kata kunci berulang', 'Sama untuk seluruh halaman', 'Deskripsi relevan membantu pengguna memahami halaman.'],
                    ['Apakah metadata SEO menjamin posisi teratas?', 'Tidak', 'Ya, selalu', 'Ya, jika memakai h1', 'SEO dipengaruhi banyak faktor; metadata bukan jaminan ranking.'],
                    ['Apa yang sebaiknya tidak menjadi satu-satunya penanda status?', 'Warna', 'Teks', 'Ikon beserta label', 'Sebagian pengguna tidak dapat membedakan informasi dari warna saja.'],
                    ['Cara praktis memeriksa akses keyboard adalah?', 'Gunakan Tab, Shift+Tab, Enter, dan Space tanpa mouse', 'Matikan browser', 'Ubah resolusi gambar', 'Uji keyboard membantu menemukan kontrol yang tidak dapat dijangkau.'],
                ],
            ],
        ];
    }
}
