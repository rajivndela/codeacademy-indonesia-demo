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

class LaravelFrameworkSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'laravel-framework')->first();
        $instructor = User::whereHas('role', fn ($query) => $query->where('name', 'instruktur'))
            ->orderBy('id')
            ->first();

        if (! $category || ! $instructor) {
            throw new RuntimeException('Jalankan seeder role dan kategori sebelum kurikulum Laravel.');
        }

        $chapters = $this->chapters();
        $course = Course::updateOrCreate(
            ['slug' => 'laravel-framework-dari-nol'],
            [
                'category_id' => $category->id,
                'instructor_id' => $instructor->id,
                'title' => 'Laravel Framework dari Nol',
                'description' => 'Bangun aplikasi Laravel dengan routing, Blade, database, Eloquent, autentikasi, API, testing, dan deployment.',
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
            ['course_id' => $course->id, 'title' => 'Ujian Akhir Laravel Framework'],
            [
                'description' => 'Ujian komprehensif Laravel dari routing hingga pengujian dan deployment.',
                'type' => 'exam',
                'duration_minutes' => 45,
                'passing_grade' => 75,
                'attempt_limit' => 2,
                'shuffle_questions' => true,
            ],
        );
        $this->seedQuestions($exam, $this->finalExamQuestions());

        Assignment::updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Proyek Akhir: Sistem Manajemen Kursus'],
            [
                'created_by' => $instructor->id,
                'description' => <<<'PROJECT'
Tujuan: membangun aplikasi Laravel untuk mengelola kursus dan pendaftaran siswa.

Persyaratan:
1. Rancang migration, model, dan relasi kategori-kursus-pendaftaran.
2. Buat CRUD kursus dengan validasi server dan authorization instruktur.
3. Gunakan Blade dengan escaping untuk menampilkan data.
4. Tambahkan autentikasi dan batasi route menggunakan middleware/policy.
5. Tulis feature test untuk akses yang diizinkan, validasi, dan penolakan akses.
6. Simpan konfigurasi rahasia pada environment dan dokumentasikan deployment.

Langkah: buat skema; implementasikan model dan route; bangun form dan daftar; tambahkan authorization; tulis test; jalankan migration dan test pada database pengembangan.

Tools: PHP 8.2+, Composer, Laravel 12, MySQL, Node.js, dan browser.

Rubrik (100 poin): skema dan relasi 20; CRUD 20; validasi dan authorization 25; test 20; dokumentasi/deployment 15.

Pengumpulan: unggah ZIP berisi source, test, dan README. Jangan menyertakan .env atau secret. Instruktur menilai proyek serta memberikan feedback melalui halaman pengumpulan tugas.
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
                'title' => 'Pengenalan, Instalasi, dan Struktur Laravel',
                'short_title' => 'Pengenalan Laravel',
                'slug' => 'pengenalan-instalasi-laravel',
                'description' => 'Mengenal Laravel, kebutuhan lingkungan, Composer, Artisan, dan struktur proyek.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Jelaskan kegunaan Laravel, siapkan proyek lokal, dan kenali bagian penting struktur folder.

**Prasyarat:** PHP 8.2+, Composer, konsep PHP dan HTTP dasar. **Estimasi:** 35 menit.

## Pengantar dan teori
Laravel adalah framework PHP untuk membangun aplikasi web dengan konvensi MVC, dependency injection, routing, ORM, validasi, dan tooling terintegrasi. Composer mengelola dependency PHP; Artisan menjalankan perintah proyek. Versi package harus mengikuti versi Laravel yang dipakai proyek.

Folder `routes` mendefinisikan endpoint; `app` berisi kode aplikasi; `resources/views` menyimpan Blade; `database/migrations` mendeskripsikan skema; `public` adalah document root web. Jangan letakkan `.env` atau file privat dalam direktori publik.

```powershell
composer create-project laravel/laravel:^12.0 codeacademy
cd codeacademy
php artisan about
```
Gunakan versi PHP yang didukung oleh dependency proyek dan verifikasi lingkungan sebelum instalasi.

## Latihan dan ringkasan
Buat proyek lokal, jalankan `php artisan about`, dan temukan route, view, migration, serta konfigurasi.

Referensi: Laravel 12 Documentation, "Installation".
MARKDOWN,
                'questions' => [
                    ['Apa peran utama Laravel?', 'Framework untuk membangun aplikasi web PHP', 'Database engine', 'Browser', 'Laravel menyediakan struktur dan tooling aplikasi web PHP.'],
                    ['Tool yang mengelola dependency PHP adalah?', 'Composer', 'Vite saja', 'MySQL Workbench', 'Composer mengelola package PHP.'],
                    ['Apa fungsi Artisan?', 'Menjalankan perintah dan tooling Laravel', 'Menyimpan gambar', 'Mengganti web server', 'Artisan adalah command-line interface Laravel.'],
                    ['Folder view Blade umumnya berada di?', 'resources/views', 'public/database', 'vendor/routes', 'resources/views memuat template Blade.'],
                    ['Di mana migration biasanya disimpan?', 'database/migrations', 'resources/images', 'public/vendor', 'Migration berada pada database/migrations.'],
                    ['Folder yang menjadi document root publik adalah?', 'public', 'app', 'storage/framework', 'Web server hanya perlu menyajikan isi public.'],
                    ['Apakah .env sebaiknya ditempatkan di public?', 'Tidak', 'Ya', 'Hanya untuk production', '.env berisi konfigurasi yang tidak boleh dapat diunduh publik.'],
                    ['Apa yang dimaksud MVC secara umum?', 'Pemisahan model, view, dan controller', 'Tipe database', 'Format file CSS', 'MVC memisahkan data, tampilan, dan alur request.'],
                    ['Apa yang sebaiknya dilakukan sebelum memasang Laravel?', 'Memeriksa versi PHP dan dependency yang didukung', 'Menghapus semua project', 'Menyalin .env ke public', 'Kesesuaian runtime mencegah kegagalan dependency.'],
                    ['Apa fungsi php artisan about?', 'Menampilkan ringkasan lingkungan dan konfigurasi aplikasi', 'Menghapus migration', 'Membuat akun database', 'Perintah about membantu memeriksa informasi aplikasi.'],
                ],
            ],
            [
                'title' => 'Routing dan Controller',
                'short_title' => 'Routing dan Controller',
                'slug' => 'routing-controller-laravel',
                'description' => 'Mendefinisikan route bernama dan memindahkan penanganan request ke controller.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Buat route HTTP bernama, arahkan request ke controller, dan validasi parameter route.

**Prasyarat:** HTTP method, PHP function, dan struktur Laravel. **Estimasi:** 35 menit.

## Teori dan subbab
Route memetakan method dan URI ke aksi. Beri nama route agar link dan redirect tidak bergantung pada URL literal. Controller mengelompokkan penanganan request dan sebaiknya mendelegasikan aturan domain ke model/service yang sesuai.

Route parameter dapat wajib atau opsional. Route model binding mencari record berdasarkan key; gunakan authorization/policy setelah model ditemukan. Hindari menaruh logika bisnis panjang dalam closure route.

```php
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->name('courses.show');
```
Blade dapat membuat URL dengan `route('courses.show', $course)`.

## Latihan dan ringkasan
Buat route index dan detail untuk kursus. Uji method, parameter tidak ditemukan, dan nama route menggunakan `route:list`.

Referensi: Laravel 12 Documentation, "Routing" dan "Controllers".
MARKDOWN,
                'questions' => [
                    ['Apa fungsi route?', 'Memetakan request HTTP ke aksi aplikasi', 'Membuat tabel database otomatis', 'Mengatur ukuran gambar', 'Route menghubungkan method/URI dengan handler.'],
                    ['Apa manfaat route name?', 'Membuat link dan redirect tidak bergantung URL literal', 'Membuat pengguna admin', 'Menghapus middleware', 'Nama route menjadi referensi stabil dalam aplikasi.'],
                    ['Controller sebaiknya berisi?', 'Penanganan request yang terorganisasi dan tipis', 'Seluruh HTML serta SQL campur aduk', 'Secret key', 'Controller mengoordinasikan request, bukan menampung semua domain logic.'],
                    ['Route model binding dapat melakukan?', 'Mencari model berdasarkan route parameter', 'Membuat migration', 'Mengubah CSS ke PHP', 'Binding menghubungkan parameter dengan record model.'],
                    ['Apa yang tetap diperlukan setelah route model binding?', 'Authorization untuk memastikan akses pengguna', 'Menghapus validasi', 'Menonaktifkan authentication', 'Menemukan model tidak otomatis memberi hak akses.'],
                    ['Perintah untuk melihat daftar route Laravel adalah?', 'php artisan route:list', 'php artisan view:routes', 'composer routes', 'route:list menampilkan route terdaftar.'],
                    ['Apa risiko logika bisnis sangat panjang di route closure?', 'Sulit diuji dan dipelihara', 'URL otomatis aman', 'Database menjadi read-only', 'Pemisahan controller/service memudahkan struktur dan test.'],
                    ['Method HTTP untuk menampilkan halaman baca umumnya?', 'GET', 'DELETE', 'PATCH', 'GET meminta representasi resource.'],
                    ['Di mana route web aplikasi umumnya didefinisikan?', 'routes/web.php', 'public/index.css', 'database/routes.sql', 'routes/web.php berisi route web.'],
                    ['Apa cara yang benar membuat URL untuk route bernama?', 'route(\'courses.show\', $course)', 'path literal yang dirakit manual', 'storage_path()', 'Helper route menggunakan nama dan parameter route.'],
                ],
            ],
            [
                'title' => 'Blade dan Tampilan',
                'short_title' => 'Blade',
                'slug' => 'blade-laravel',
                'description' => 'Menyusun layout, component, control directive, dan output escaping pada Blade.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Gunakan layout Blade, kirim data dari controller, dan pertahankan output escaping.

**Prasyarat:** HTML dan routing. **Estimasi:** 35 menit.

## Teori dan subbab
Blade adalah templating engine Laravel. Layout dapat menyediakan section yang diisi halaman anak; component membantu memakai ulang fragmen UI. Directive seperti `@if`, `@foreach`, dan `@csrf` menyederhanakan markup berbasis kondisi.

Ekspresi `{{ $value }}` di-escape secara default. `{!! $value !!}` menampilkan HTML mentah dan hanya boleh digunakan untuk konten tepercaya yang telah disanitasi. Jangan membangun SQL atau markup aktif dengan input pengguna.

```blade
<h1>{{ $course->title }}</h1>
@foreach($course->lessons as $lesson)
    <p>{{ $lesson->title }}</p>
@endforeach
```
Output menggunakan escaping Blade dan loop hanya menampilkan data yang disiapkan aplikasi.

## Latihan dan ringkasan
Buat layout dengan header/footer, tampilkan daftar kursus, dan uji judul yang berisi karakter `<` agar tetap menjadi teks.

Referensi: Laravel 12 Documentation, "Blade Templates".
MARKDOWN,
                'questions' => [
                    ['Apa fungsi Blade?', 'Merender template view Laravel', 'Mengelola server MySQL', 'Mengganti PHP runtime', 'Blade adalah templating engine Laravel.'],
                    ['Ekspresi {{ $value }} secara default melakukan?', 'HTML escaping', 'Menjalankan SQL', 'Menghapus spasi file', 'Blade escape output ekspresi secara default.'],
                    ['Apa risiko {!! $value !!}?', 'HTML mentah dapat memicu XSS bila tidak tepercaya', 'Nilai selalu di-hash', 'Semua CSS hilang', 'Unescaped output dapat mengeksekusi markup berbahaya.'],
                    ['Directive untuk iterasi collection adalah?', '@foreach', '@includeOnly', '@database', '@foreach menjalankan loop Blade.'],
                    ['Directive untuk menyertakan token CSRF adalah?', '@csrf', '@authKey', '@tokenize', '@csrf menambahkan token CSRF tersembunyi.'],
                    ['Apa manfaat layout Blade?', 'Menggunakan kerangka tampilan bersama', 'Mengganti route', 'Menyimpan kredensial', 'Layout mengurangi duplikasi kerangka halaman.'],
                    ['Kapan raw HTML boleh dirender?', 'Hanya jika konten tepercaya dan disanitasi sesuai kebutuhan', 'Untuk semua input pengguna', 'Saat memakai GET', 'HTML mentah memerlukan trust/sanitasi yang kuat.'],
                    ['Apa kegunaan component Blade?', 'Menggunakan ulang bagian antarmuka', 'Menjalankan migration', 'Membuat foreign key', 'Component memisahkan fragmen UI reusable.'],
                    ['Controller mengirim data ke view dengan?', 'Data view atau compact/array saat return view', 'Query string saja', 'File CSS', 'View menerima data yang diberikan controller.'],
                    ['Cara menguji escaping Blade adalah?', 'Masukkan teks uji berisi markup dan pastikan ditampilkan sebagai teks', 'Gunakan hanya angka', 'Matikan escaping', 'Pengujian memastikan markup tidak ditafsirkan sebagai HTML.'],
                ],
            ],
            [
                'title' => 'Migration dan Skema Database',
                'short_title' => 'Migration',
                'slug' => 'migration-laravel',
                'description' => 'Mendeskripsikan skema database dengan migration yang dapat dijalankan dan dibatalkan.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Buat migration untuk tabel, kolom, foreign key, dan indeks tanpa menghapus data yang ada.

**Prasyarat:** SQL dasar dan konfigurasi database. **Estimasi:** 35 menit.

## Teori dan subbab
Migration adalah version control untuk skema database. `up()` menerapkan perubahan; `down()` membalikkan perubahan. Gunakan foreign key, unique constraint, index, timestamps, dan nullable sesuai aturan domain.

`migrate` menerapkan migration yang belum berjalan. `rollback` membatalkan batch terakhir, jadi pahami dampaknya sebelum digunakan pada data berharga. Jangan menjalankan `migrate:fresh` pada database yang memiliki data karena perintah itu menghapus seluruh tabel.

```php
Schema::create('courses', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->timestamps();
});
```

## Latihan dan ringkasan
Buat migration tabel course dan enrollment dengan foreign key. Jalankan pada database pengujian dan periksa struktur hasil.

Referensi: Laravel 12 Documentation, "Migrations".
MARKDOWN,
                'questions' => [
                    ['Apa fungsi migration?', 'Mencatat dan menerapkan perubahan skema secara terurut', 'Menyimpan view HTML saja', 'Mengganti user login', 'Migration adalah version control skema.'],
                    ['Method untuk menerapkan skema adalah?', 'up()', 'render()', 'handleView()', 'up menerapkan operasi migration.'],
                    ['Method untuk membalikkan skema adalah?', 'down()', 'undoHtml()', 'back()', 'down mendeskripsikan rollback migration.'],
                    ['Apa yang dilakukan php artisan migrate?', 'Menjalankan migration yang belum diterapkan', 'Menghapus semua user', 'Membuat file CSS', 'migrate menjalankan migration pending.'],
                    ['Mengapa migrate:fresh berbahaya pada database berisi data?', 'Menghapus seluruh tabel lalu membuat ulang', 'Hanya menampilkan skema', 'Tidak menjalankan apa pun', 'Perintah fresh menghancurkan data tabel.'],
                    ['Constraint untuk mencegah duplikasi nilai adalah?', 'unique', 'nullable', 'timestamps', 'Unique constraint menolak nilai duplikat.'],
                    ['Apa guna foreign key?', 'Menjaga relasi antar tabel', 'Mengurutkan file view', 'Mengganti hash password', 'Foreign key menjaga referential integrity.'],
                    ['Kapan rollback sebaiknya dijalankan?', 'Setelah memahami batch dan dampak pada data', 'Tanpa memeriksa lingkungan', 'Setiap request', 'Rollback dapat mengubah atau menghapus struktur/data.'],
                    ['Mengapa migration memakai index?', 'Mendukung pola pencarian yang diperlukan', 'Semua kolom wajib di-index', 'Untuk menampilkan ikon', 'Index perlu berdasarkan query workload.'],
                    ['Di mana skema migration sebaiknya diuji?', 'Database pengujian atau pengembangan terisolasi', 'Langsung pada produksi tanpa backup', 'Browser pengguna', 'Pengujian terisolasi mencegah dampak pada data produksi.'],
                ],
            ],
            [
                'title' => 'Eloquent ORM dan Relasi',
                'short_title' => 'Eloquent ORM',
                'slug' => 'eloquent-laravel',
                'description' => 'Menggunakan model, query builder, relasi Eloquent, dan mass-assignment protection.',
                'duration' => 40,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Mewakili tabel dengan model, membaca relasi, dan menghindari query berulang.

**Prasyarat:** model relasional dan migration. **Estimasi:** 40 menit.

## Teori dan subbab
Eloquent adalah ORM Laravel. Model menyediakan operasi query dan relasi seperti `belongsTo`, `hasMany`, serta `belongsToMany`. Query builder mengikat parameter untuk nilai. Jangan memasukkan input pengguna ke nama kolom tanpa allowlist.

Mass assignment dibatasi melalui `$fillable` atau `$guarded`. Untuk mencegah N+1 query, gunakan eager loading dengan `with()`. Gunakan pagination pada daftar besar, dan pilih kolom yang diperlukan.

```php
$courses = Course::with('instructor')
    ->where('status', 'published')
    ->latest()
    ->paginate(12);
```
Query mengambil kursus published, memuat instructor sekaligus, lalu membagi hasil menjadi halaman.

## Latihan dan ringkasan
Buat relasi kategori-kursus dan ambil katalog dengan eager loading. Periksa query count pada dataset kecil.

Referensi: Laravel 12 Documentation, "Eloquent ORM".
MARKDOWN,
                'questions' => [
                    ['Apa fungsi Eloquent?', 'ORM untuk berinteraksi dengan database melalui model', 'Renderer CSS', 'SMTP server', 'Eloquent memetakan model ke data relasional.'],
                    ['Relasi many-to-one dari Course ke Category biasanya?', 'belongsTo', 'hasMany', 'belongsToMany', 'Setiap course memiliki satu category terkait.'],
                    ['Relasi satu Course ke banyak Lesson adalah?', 'hasMany', 'belongsTo', 'hasOne selalu', 'Course memiliki banyak lesson.'],
                    ['Apa tujuan $fillable?', 'Membatasi atribut yang dapat di-mass assign', 'Menentukan stylesheet', 'Mengatur route URL', 'fillable melindungi kolom dari mass assignment sembarang.'],
                    ['Apa masalah N+1 query?', 'Query tambahan berulang untuk setiap record', 'Tabel tidak memiliki nama', 'Migration hilang', 'Lazy loading relasi dalam loop dapat menghasilkan banyak query.'],
                    ['Cara umum eager loading relasi adalah?', 'with()', 'onlyCss()', 'loadRoute()', 'with memuat relasi bersama query utama.'],
                    ['Mengapa paginate digunakan pada katalog besar?', 'Membatasi hasil per halaman', 'Menghapus database', 'Membuat semua query sinkron', 'Pagination mengendalikan jumlah record per request.'],
                    ['Apakah parameter nilai pada query builder Laravel diikat?', 'Ya, query builder menggunakan parameter binding', 'Tidak, selalu string concat', 'Hanya pada migration', 'Parameter binding membantu melindungi nilai query.'],
                    ['Apa yang harus dilakukan untuk input nama kolom sort?', 'Validasi terhadap allowlist kolom', 'Langsung gunakan sebagai SQL', 'Hash lalu gunakan sebagai kolom', 'Identifier tidak diperlakukan seperti parameter nilai biasa.'],
                    ['Apa manfaat memilih kolom yang diperlukan?', 'Mengurangi data berlebih dan memperjelas hasil', 'Menghilangkan authorization', 'Menonaktifkan relasi', 'Select kolom spesifik menghindari pengambilan berlebih.'],
                ],
            ],
            [
                'title' => 'CRUD dan Validasi',
                'short_title' => 'CRUD',
                'slug' => 'crud-validasi-laravel',
                'description' => 'Membangun alur CRUD dengan Form Request, validasi, redirect, dan flash message.',
                'duration' => 40,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Bangun create, read, update, delete dengan validasi server dan respons yang konsisten.

**Prasyarat:** routing, controller, Blade, dan Eloquent. **Estimasi:** 40 menit.

## Teori dan subbab
Resource controller dapat menyediakan aksi CRUD dengan konvensi route. Validasi request dilakukan sebelum menyimpan data. Form Request membantu memisahkan rules dan authorization request dari controller. Gunakan transaction untuk beberapa perubahan yang harus berhasil sebagai satu unit.

Gunakan method spoofing Blade untuk PUT/PATCH/DELETE; semua form mutasi tetap dilindungi CSRF. Setelah aksi, arahkan pengguna dengan redirect dan pesan status yang jelas. Hapus record hanya setelah otorisasi dan dampak relasi dipahami.

```php
$data = $request->validate([
    'title' => ['required', 'string', 'max:150'],
]);
$course->update($data);
```
Hanya data tervalidasi yang diberikan ke model.

## Latihan dan ringkasan
Buat form kursus create/edit, validasi judul, tampilkan error, dan uji penghapusan tanpa izin.

Referensi: Laravel 12 Documentation, "Validation" dan "Controllers".
MARKDOWN,
                'questions' => [
                    ['Apa arti CRUD?', 'Create, Read, Update, Delete', 'Compile, Run, Upload, Deploy', 'Cache, Route, User, Data', 'CRUD adalah operasi dasar pengelolaan record.'],
                    ['Kapan validasi request dilakukan?', 'Sebelum data disimpan atau diproses lebih lanjut', 'Setelah output dikirim', 'Hanya pada JavaScript', 'Server-side validation dilakukan sebelum operasi domain.'],
                    ['Apa manfaat Form Request?', 'Memisahkan rules dan authorization request', 'Menggantikan database', 'Menyimpan CSS', 'Form Request mengelompokkan validasi dan authorization.'],
                    ['Method form untuk mengubah data resource umumnya?', 'PUT atau PATCH', 'TRACE saja', 'OPTIONS untuk delete', 'PUT/PATCH digunakan untuk update resource.'],
                    ['Apa fungsi @method pada Blade form?', 'Menyimulasikan HTTP method yang tidak didukung form HTML', 'Menambahkan auth user', 'Membuat model otomatis', 'Method spoofing mengirim hidden field untuk method.'],
                    ['Apa perlindungan untuk form mutasi web Laravel?', 'CSRF token', 'Hanya CSS class', 'Query string kosong', '@csrf menambahkan token untuk middleware CSRF.'],
                    ['Mengapa hanya data tervalidasi yang disimpan?', 'Membatasi input sesuai aturan aplikasi', 'Agar query tidak perlu database', 'Supaya semua kolom global', 'Validasi mengurangi input tak sesuai dan risiko.'],
                    ['Kapan transaction penting untuk CRUD?', 'Saat beberapa perubahan harus berhasil atau gagal bersama', 'Untuk semua tampilan statis', 'Saat memuat CSS', 'Transaction menjaga perubahan multi-step sebagai satu unit.'],
                    ['Apa yang harus dilakukan sebelum menghapus record?', 'Memastikan authorization dan dampak relasi', 'Mengabaikan foreign key', 'Menghapus seluruh tabel', 'Penghapusan berdampak pada data terhubung dan hak akses.'],
                    ['Bagaimana menyampaikan hasil CRUD kepada pengguna?', 'Redirect dengan pesan status yang jelas', 'Diam tanpa respons', 'Tampilkan exception database lengkap', 'Feedback membantu pengguna mengetahui hasil aksi.'],
                ],
            ],
            [
                'title' => 'Authentication dan Middleware',
                'short_title' => 'Auth dan Middleware',
                'slug' => 'authentication-middleware-laravel',
                'description' => 'Melindungi route dengan authentication, middleware, policy, dan verifikasi email.',
                'duration' => 40,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Bedakan authentication dari authorization dan batasi akses route secara konsisten.

**Prasyarat:** routing, session, dan CRUD. **Estimasi:** 40 menit.

## Teori dan subbab
Authentication menjawab siapa pengguna; authorization menentukan tindakan yang boleh dilakukan. Middleware dapat memeriksa autentikasi, verifikasi email, throttle, atau kondisi request sebelum controller berjalan. Policy mengorganisasi aturan akses terhadap model.

Setiap mutasi harus memeriksa authorization di server, bukan hanya menyembunyikan tombol. Password disimpan dengan hashing adaptif. Session ID perlu diregenerasi setelah login; gunakan CSRF protection untuk form dan rate limit pada endpoint sensitif.

```php
Route::middleware(['auth', 'verified'])
    ->group(function () {
        Route::get('/dashboard', DashboardController::class);
    });
```
Middleware `auth` dan `verified` membatasi route kepada pengguna terautentikasi dan terverifikasi.

## Latihan dan ringkasan
Buat route siswa dan instruktur dengan middleware serta policy. Uji akses tamu, pemilik, dan pengguna lain.

Referensi: Laravel 12 Documentation, "Authentication", "Authorization", dan "Middleware".
MARKDOWN,
                'questions' => [
                    ['Authentication menjawab pertanyaan?', 'Siapa pengguna', 'Apa warna tombol', 'Berapa ukuran database', 'Authentication memverifikasi identitas.'],
                    ['Authorization menentukan?', 'Tindakan atau resource yang boleh diakses', 'Password pengguna', 'Versi CSS', 'Authorization memeriksa hak atas aksi/resource.'],
                    ['Apa fungsi middleware?', 'Memeriksa atau memproses request sebelum mencapai handler', 'Membuat table HTML', 'Mengganti model', 'Middleware berada pada pipeline HTTP.'],
                    ['Apa fungsi policy?', 'Mengorganisasi aturan authorization untuk model/aksi', 'Menyimpan cookie plaintext', 'Membuat route publik', 'Policy memusatkan aturan izin terhadap model.'],
                    ['Apakah menyembunyikan tombol cukup untuk authorization?', 'Tidak, akses harus diperiksa di server', 'Ya, HTML selalu rahasia', 'Ya, jika memakai CSS', 'Pengguna dapat mengirim request langsung ke server.'],
                    ['Bagaimana password sebaiknya disimpan?', 'Hash adaptif menggunakan fasilitas framework', 'Plaintext di database', 'Base64 di cookie', 'Password harus di-hash, bukan dienkripsi reversibel/plaintext.'],
                    ['Kapan session ID perlu diregenerasi?', 'Setelah login atau peningkatan privilege', 'Setiap kali CSS dimuat', 'Tidak pernah', 'Regenerasi mengurangi session fixation.'],
                    ['Apa fungsi verified middleware?', 'Membatasi akses pada pengguna yang memverifikasi email', 'Membuat database baru', 'Mengaktifkan debug output', 'Middleware verified memeriksa verifikasi email.'],
                    ['Apa tujuan rate limiting?', 'Membatasi frekuensi request', 'Menyimpan lebih banyak password', 'Mempercepat semua query', 'Throttle membantu mengendalikan request berulang.'],
                    ['Apa yang harus diuji pada policy?', 'Pemilik, pengguna lain, dan akses yang ditolak', 'Hanya halaman tanpa login', 'Warna halaman', 'Pengujian authorization mencakup kasus positif dan negatif.'],
                ],
            ],
            [
                'title' => 'API dan JSON',
                'short_title' => 'API dan JSON',
                'slug' => 'api-json-laravel',
                'description' => 'Membuat endpoint JSON dengan validasi, resource, autentikasi, dan status HTTP yang benar.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Rancang endpoint API yang konsisten dan kembalikan status serta data yang sesuai.

**Prasyarat:** routing, controller, validasi, dan HTTP dasar. **Estimasi:** 35 menit.

## Teori dan subbab
API menyediakan kontrak komunikasi untuk klien. Gunakan method HTTP sesuai semantik, validasi payload, dan bentuk response konsisten. API Resource membantu mengontrol field yang diekspos. Jangan mengirim atribut internal atau secret.

Autentikasi API harus memakai mekanisme yang sesuai kebutuhan dan penyimpanan token yang aman. Rate limit endpoint publik, dokumentasikan skema, dan gunakan pagination. Jangan menaruh secret server pada frontend.

```php
return response()->json([
    'data' => ['id' => $course->id, 'title' => $course->title],
], 200);
```
Respons hanya menampilkan field yang memang menjadi kontrak publik.

## Latihan dan ringkasan
Buat endpoint daftar kursus dengan pagination dan resource. Uji response sukses, validasi gagal, dan akses tanpa token.

Referensi: Laravel 12 Documentation, "API Resources".
MARKDOWN,
                'questions' => [
                    ['Format umum untuk pertukaran data API adalah?', 'JSON', 'Blade source mentah', 'CSS selector', 'JSON adalah format data umum pada API.'],
                    ['Apa manfaat API Resource?', 'Mengontrol bentuk data yang diekspos', 'Menjalankan migration otomatis', 'Mengganti password', 'Resource memformat output API secara eksplisit.'],
                    ['Apa yang sebaiknya tidak dikirim dalam response publik?', 'Secret dan atribut internal yang tidak diperlukan', 'ID resource yang boleh dilihat', 'Data yang menjadi kontrak', 'Response harus menerapkan data minimization.'],
                    ['Status HTTP 200 umumnya menunjukkan?', 'Permintaan berhasil', 'Validasi selalu gagal', 'Server tidak ditemukan', '200 menyatakan keberhasilan umum.'],
                    ['Apa status yang lazim untuk validasi gagal?', '422', '200', '301', 'Laravel biasanya memakai 422 untuk validation errors pada JSON.'],
                    ['Apa tujuan pagination API?', 'Membatasi hasil per response', 'Mengirim seluruh database', 'Menonaktifkan autentikasi', 'Pagination mengendalikan jumlah data dan beban.'],
                    ['Apa tindakan untuk endpoint publik yang sensitif?', 'Terapkan rate limit dan validasi', 'Taruh secret di frontend', 'Nonaktifkan log', 'Throttle dan validation melindungi resource API.'],
                    ['Apa fungsi API authentication?', 'Memverifikasi identitas atau token pemanggil', 'Mengganti HTTP method', 'Memformat CSS', 'API auth mengautentikasi klien sesuai skema.'],
                    ['Mengapa dokumentasi API penting?', 'Menjelaskan kontrak request, response, dan error', 'Membuat server berjalan otomatis', 'Menghapus testing', 'Dokumentasi membantu klien menggunakan API dengan benar.'],
                    ['Di mana secret server tidak boleh disimpan?', 'Bundle frontend publik', 'Secret manager server', 'Konfigurasi environment terlindungi', 'Kode browser dapat dilihat pengguna.'],
                ],
            ],
            [
                'title' => 'Testing Laravel',
                'short_title' => 'Testing Laravel',
                'slug' => 'testing-laravel',
                'description' => 'Menulis unit dan feature test untuk HTTP, database, validasi, dan authorization.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Buat test yang memverifikasi perilaku aplikasi dan menemukan regresi sebelum rilis.

**Prasyarat:** routing, model, dan CRUD. **Estimasi:** 35 menit.

## Teori dan subbab
Unit test memeriksa unit kecil secara terisolasi; feature test memeriksa alur aplikasi seperti request HTTP dan database. Gunakan database pengujian yang terpisah, factory, dan `RefreshDatabase` bila sesuai. Jangan menjalankan test yang menghapus database development atau produksi.

Uji kasus sukses, input invalid, pengguna tanpa izin, dan batas data. Assert status response, record yang tersimpan, serta tampilan penting. Test harus menguji perilaku, bukan hanya mengulang implementasi.

```php
$this->actingAs($student)
    ->get('/siswa/dashboard')
    ->assertOk();
```
Feature test dapat mensimulasikan pengguna terautentikasi dan memeriksa response.

## Latihan dan ringkasan
Tulis test untuk pembuatan kursus, validasi judul kosong, dan penolakan akses oleh instruktur lain.

Referensi: Laravel 12 Documentation, "Testing".
MARKDOWN,
                'questions' => [
                    ['Apa yang diuji unit test?', 'Unit kecil secara terisolasi', 'Seluruh deployment internet', 'CSS di setiap browser otomatis', 'Unit test berfokus pada unit logika terbatas.'],
                    ['Apa yang sering diuji feature test Laravel?', 'Alur request, response, dan integrasi database', 'Hanya sintaks CSS', 'Koneksi keyboard', 'Feature test memverifikasi perilaku aplikasi dari perspektif fitur.'],
                    ['Database test sebaiknya?', 'Terpisah dan aman dari data produksi', 'Database produksi utama', 'Tidak pernah memakai database', 'Isolasi mencegah test merusak data nyata.'],
                    ['Apa fungsi RefreshDatabase?', 'Menyiapkan database pengujian untuk state bersih', 'Menghapus production DB', 'Memperbarui package composer', 'Trait mengelola migrasi/database untuk test.'],
                    ['Kasus apa yang penting diuji untuk authorization?', 'Pengguna lain yang tidak berhak harus ditolak', 'Hanya admin sukses', 'Hanya tampilan tombol', 'Tes negatif memastikan pembatasan server.'],
                    ['Apa yang sebaiknya di-assert dalam feature test?', 'Status response dan perubahan data yang diharapkan', 'Hanya waktu sistem', 'Warna editor saja', 'Assertions memeriksa perilaku yang terlihat dan persisted.'],
                    ['Apa manfaat factory?', 'Membuat data test terstruktur', 'Mengganti migration production', 'Mengirim email sungguhan', 'Factory memudahkan pembuatan record test.'],
                    ['Kapan test perlu dijalankan?', 'Setelah perubahan dan sebelum rilis', 'Hanya setelah ada bug di produksi', 'Tidak pernah', 'Test mendeteksi regresi lebih awal.'],
                    ['Apa contoh kasus batas?', 'Nilai tepat di sekitar batas validasi', 'Hanya nilai normal', 'Hanya halaman statis', 'Boundary test menemukan kesalahan kondisi.'],
                    ['Mengapa test tidak sebaiknya mengulang detail implementasi?', 'Agar fokus pada kontrak dan perilaku yang diharapkan', 'Agar tidak ada assertion', 'Supaya test lebih lambat', 'Tes perilaku lebih tahan refactor internal.'],
                ],
            ],
            [
                'title' => 'Deployment dan Konfigurasi',
                'short_title' => 'Deployment',
                'slug' => 'deployment-laravel',
                'description' => 'Menyiapkan konfigurasi produksi, asset, cache, storage, dan praktik deployment aman.',
                'duration' => 35,
                'content' => <<<'MARKDOWN'
## Tujuan belajar
Siapkan deployment Laravel dengan konfigurasi lingkungan, asset build, migrasi terencana, dan operasi yang aman.

**Prasyarat:** struktur aplikasi, database, dan testing. **Estimasi:** 35 menit.

## Teori dan subbab
Production harus menggunakan document root `public`, HTTPS, debug dimatikan, secret di environment manager, serta izin file yang terbatas. Install dependency production sesuai lockfile dan build asset melalui Vite. Atur storage, queue, scheduler, log, mail, dan backup berdasarkan kebutuhan layanan.

Perubahan skema perlu diuji, dibackup, dan dijalankan dengan langkah rollback yang jelas. `php artisan migrate --force` cocok untuk deployment yang disetujui; jangan gunakan `migrate:fresh` pada data yang ada. Cache config/route/view hanya setelah konfigurasi benar.

```powershell
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
Perintah cache membantu optimasi; proses deploy harus tetap memiliki prosedur pemulihan.

## Latihan dan ringkasan
Buat checklist release berisi backup, build, migration, smoke test, log, dan rollback. Jangan menaruh `.env` di web root.

Referensi: Laravel 12 Documentation, "Deployment".
MARKDOWN,
                'questions' => [
                    ['Document root web server Laravel sebaiknya mengarah ke?', 'Direktori public', 'Direktori .env', 'Direktori vendor saja', 'public adalah entry point yang aman untuk web server.'],
                    ['Mode debug produksi sebaiknya?', 'Dimatikan', 'Selalu menampilkan stack trace', 'Ditentukan oleh query string', 'Debug detail dapat membocorkan informasi sensitif.'],
                    ['Di mana secret produksi sebaiknya dikelola?', 'Environment/secret manager yang terlindungi', 'Repository publik', 'HTML halaman login', 'Secret harus berada di konfigurasi aman server.'],
                    ['Apa tujuan Vite build?', 'Menghasilkan asset frontend untuk distribusi', 'Menjalankan migration database', 'Membuat user MySQL', 'Vite mem-build CSS/JavaScript aplikasi.'],
                    ['Apa yang harus dilakukan sebelum perubahan database produksi?', 'Uji, backup, dan rencanakan rollback', 'Jalankan migrate:fresh', 'Hapus semua tabel', 'Perubahan harus memiliki mitigasi dan pemulihan.'],
                    ['Apa yang tidak boleh dijalankan pada database berisi data?', 'migrate:fresh', 'migrate --force yang disetujui', 'backup', 'fresh menghapus seluruh tabel sebelum migration.'],
                    ['Apa manfaat config:cache?', 'Mengoptimalkan pemuatan konfigurasi', 'Mengganti secret manager', 'Membuka debug', 'Cache mengurangi pekerjaan pemuatan konfigurasi.'],
                    ['Apa yang perlu dipantau setelah deployment?', 'Log, health, error, dan alur utama', 'Hanya warna logo', 'Jumlah komentar kode', 'Observability membantu mendeteksi kegagalan rilis.'],
                    ['Mengapa backup harus diuji pemulihannya?', 'Backup yang tidak dapat dipulihkan tidak memenuhi tujuan recovery', 'Agar file lebih kecil', 'Untuk mempercepat Blade', 'Restore test memastikan backup dapat digunakan.'],
                    ['Apa praktik penanganan deployment yang baik?', 'Rilis terencana dengan smoke test dan rollback', 'Unggah file acak tanpa verifikasi', 'Simpan secret di frontend', 'Prosedur rilis mengurangi risiko dan mempercepat pemulihan.'],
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
            ['Tool pengelola dependency PHP adalah?', 'Composer', 'Vite', 'MySQL', 'Composer mengelola package PHP.'],
            ['Perintah Laravel untuk melihat daftar route?', 'php artisan route:list', 'php artisan route:show-all-css', 'composer route', 'Artisan route:list menampilkan route.'],
            ['Route name bermanfaat untuk?', 'Membuat URL dan redirect yang tidak bergantung path literal', 'Membuat database', 'Menyimpan password', 'Nama route menjadi referensi stabil.'],
            ['Blade {{ value }} secara default melakukan?', 'Escaping HTML', 'Raw output', 'SQL binding', 'Blade meng-escape ekspresi normal.'],
            ['Apa risiko {!! value !!}?', 'XSS dari HTML tak tepercaya', 'Menonaktifkan route', 'Menghapus cache', 'Raw HTML dapat menyisipkan markup aktif.'],
            ['Migration adalah version control untuk?', 'Skema database', 'CSS', 'Session browser', 'Migration mengelola evolusi skema.'],
            ['Apa bahaya migrate:fresh?', 'Menghapus seluruh tabel dan datanya', 'Hanya menampilkan query', 'Tidak mengubah database', 'fresh menghancurkan tabel sebelum membuat ulang.'],
            ['Relasi course ke banyak lesson biasanya?', 'hasMany', 'belongsTo', 'belongsToMany selalu', 'Course memiliki banyak lesson.'],
            ['Apa manfaat eager loading?', 'Mengurangi query N+1', 'Menghapus authorization', 'Membuat HTML mentah', 'Eager loading memuat relasi lebih efisien.'],
            ['Apa tujuan Form Request?', 'Mengelompokkan validasi dan authorization request', 'Mengganti model', 'Membuat image', 'Form Request mengatur rules dan akses input.'],
            ['Apa perbedaan authentication dan authorization?', 'Identitas pengguna vs hak tindakan/resource', 'Keduanya sama persis', 'Database vs view', 'Authentication memverifikasi siapa; authorization apa yang boleh.'],
            ['Policy Laravel digunakan untuk?', 'Mengorganisasi aturan authorization', 'Membuat file CSS', 'Menjalankan compiler', 'Policy memusatkan akses model/action.'],
            ['API Resource membantu?', 'Mengontrol struktur data response API', 'Menghapus controller', 'Mengubah route web menjadi CSS', 'Resource membentuk representasi API.'],
            ['HTTP error pada fetch/response perlu?', 'Diperiksa statusnya; jangan anggap semua sukses', 'Diabaikan', 'Dikonversi menjadi 200', 'Status response perlu diverifikasi.'],
            ['Feature test cocok untuk menguji?', 'Alur request dan integrasi aplikasi', 'Hanya deklarasi tipe PHP', 'Ukuran gambar saja', 'Feature test memeriksa perilaku aplikasi.'],
            ['Database test harus menggunakan?', 'Database terisolasi', 'Data produksi aktif', 'Tidak ada reset', 'Isolasi mencegah perubahan pada data nyata.'],
            ['Document root deployment seharusnya?', 'public', 'app', 'database', 'Hanya public berisi entry point web.'],
            ['Secret produksi seharusnya disimpan?', 'Dalam environment/secret manager yang aman', 'Dalam JavaScript publik', 'Dalam pesan error', 'Secret tidak boleh terbuka ke browser atau repository.'],
            ['Sebelum migration produksi perlu?', 'Uji dan backup serta siapkan rollback', 'Migrate:fresh', 'Menghapus log', 'Perubahan produksi perlu prosedur pemulihan.'],
            ['Apa langkah verifikasi pasca-deploy?', 'Smoke test dan pemantauan log/health', 'Hanya melihat source code', 'Menonaktifkan monitoring', 'Smoke test dan observability membantu memastikan rilis.'],
        ];
    }
}
