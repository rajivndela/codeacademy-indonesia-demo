<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Category;
use App\Models\Course;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class ExpandedCurriculaSeeder extends Seeder
{
    private const TRACKS = [
        'html-fundamental' => [
            'language' => 'html',
            'paths' => [
                'menengah' => ['Formulir aksesibel dan validasi native', 'Web Components untuk elemen yang dapat digunakan ulang', 'Metadata terstruktur dan audit aksesibilitas'],
                'lanjut' => ['Custom elements dan lifecycle komponen', 'Progressive enhancement untuk antarmuka tangguh', 'Audit aksesibilitas, SEO, dan performa dokumen'],
            ],
        ],
        'css-mastery' => [
            'language' => 'css',
            'paths' => [
                'menengah' => ['Arsitektur CSS dan custom properties', 'Layout adaptif dengan Grid dan container queries', 'Animasi, transisi, dan preferensi pengguna'],
                'lanjut' => ['Design tokens dan theming multi-brand', 'Strategi rendering dan optimasi CSS skala besar', 'Sistem komponen responsif dan aksesibel'],
            ],
        ],
        'javascript-programming' => [
            'language' => 'javascript',
            'paths' => [
                'menengah' => ['Asynchronous JavaScript dan Promise', 'Modul, arsitektur, dan penanganan kegagalan', 'Pengujian unit dan manipulasi DOM yang aman'],
                'lanjut' => ['Concurrency, streaming, dan cancellation', 'Optimasi runtime dan profiling aplikasi', 'Arsitektur frontend modular dan strategi pengujian'],
            ],
        ],
        'php-programming' => [
            'language' => 'php',
            'paths' => [
                'menengah' => ['Pemrograman berorientasi objek dan komposisi', 'PDO, transaksi, dan batas data', 'Validasi, exception, dan pengujian aplikasi'],
                'lanjut' => ['Desain domain dan dependency inversion', 'Keamanan sesi, otorisasi, dan audit input', 'Profiling, caching, dan operasi aplikasi'],
            ],
        ],
        'mysql-database' => [
            'language' => 'sql',
            'paths' => [
                'menengah' => ['JOIN multi-tabel dan agregasi bisnis', 'Indeks komposit dan pembacaan execution plan', 'Transaksi, isolation, dan konsistensi data'],
                'lanjut' => ['Analisis query dan strategi optimasi indeks', 'Locking, deadlock, dan konkurensi transaksi', 'Partisi, backup, dan pemulihan database'],
            ],
        ],
        'laravel-framework' => [
            'language' => 'php',
            'paths' => [
                'menengah' => ['Eloquent relationship dan query yang efisien', 'Form request, policy, dan validasi domain', 'Queue, event, dan integrasi layanan'],
                'lanjut' => ['Domain service dan batas modular aplikasi', 'Optimasi query, cache, dan observabilitas', 'Keamanan, deployment, dan strategi pengujian'],
            ],
        ],
        'python-programming' => [
            'language' => 'python',
            'paths' => [
                'pemula' => ['Sintaks, variabel, dan tipe data Python', 'Percabangan, perulangan, dan fungsi', 'List, dictionary, dan berkas sederhana'],
                'menengah' => ['Comprehension, iterator, dan generator', 'Class, exception, dan modul Python', 'Pengujian, virtual environment, dan berkas terstruktur'],
                'lanjut' => ['Decorator, context manager, dan typing', 'Concurrency dengan asyncio dan batas I/O', 'Profiling, packaging, dan arsitektur aplikasi'],
            ],
        ],
        'bootstrap-5' => [
            'language' => 'html',
            'paths' => [
                'pemula' => ['Setup Bootstrap dan utility responsif', 'Grid, breakpoint, dan layout halaman', 'Komponen navigasi, kartu, dan formulir'],
                'menengah' => ['Kustomisasi tema dan variabel Sass', 'Komponen interaktif dengan aksesibilitas', 'Layout kompleks dan utility API'],
                'lanjut' => ['Design system Bootstrap lintas produk', 'Optimasi bundle dan pemuatan komponen', 'Komponen kustom yang konsisten dan aksesibel'],
            ],
        ],
        'react-fundamentals' => [
            'language' => 'javascript',
            'paths' => [
                'pemula' => ['Komponen, JSX, dan props', 'State dan event pada antarmuka', 'Daftar data dan formulir terkontrol'],
                'menengah' => ['Custom hooks dan pemisahan tanggung jawab', 'Fetch data, loading state, dan error boundary', 'Routing, context, dan pengujian komponen'],
                'lanjut' => ['Server rendering dan strategi hydration', 'Optimasi render dan pemuatan berbasis kebutuhan', 'Arsitektur state dan batas fitur skala besar'],
            ],
        ],
        'nodejs' => [
            'language' => 'javascript',
            'paths' => [
                'pemula' => ['Runtime Node.js dan modul', 'HTTP server dan routing dasar', 'Express middleware dan REST endpoint'],
                'menengah' => ['Validasi request dan kontrak API', 'Operasi asynchronous dan error middleware', 'Autentikasi, logging, dan pengujian endpoint'],
                'lanjut' => ['Event loop, worker, dan backpressure', 'Arsitektur layanan dan ketahanan dependency', 'Observabilitas, keamanan, dan deployment Node.js'],
            ],
        ],
        'git-dan-github' => [
            'language' => 'bash',
            'paths' => [
                'pemula' => ['Repository, staging, dan commit', 'Branch, merge, dan resolusi konflik', 'Remote, push, dan pull request GitHub'],
                'menengah' => ['Rebase, cherry-pick, dan riwayat commit', 'Review pull request dan strategi branching tim', 'Tag, release, dan kolaborasi proyek'],
                'lanjut' => ['Git hooks dan pemeriksaan kualitas otomatis', 'Strategi monorepo dan pengelolaan perubahan', 'CI berbasis pull request dan pemulihan rilis'],
            ],
        ],
        'typescript' => [
            'language' => 'typescript',
            'paths' => [
                'pemula' => ['Tipe dasar dan inferensi TypeScript', 'Object type, interface, dan union', 'Fungsi bertipe dan konfigurasi compiler'],
                'menengah' => ['Generics dan batasan tipe', 'Narrowing, discriminated union, dan guard', 'Tipe utility dan kontrak modul'],
                'lanjut' => ['Conditional type dan inferensi tingkat lanjut', 'Desain API publik bertipe dan kompatibilitas', 'Strategi migrasi JavaScript ke TypeScript'],
            ],
        ],
        'tailwind-css' => [
            'language' => 'html',
            'paths' => [
                'pemula' => ['Utility class dan konfigurasi Tailwind', 'Layout responsif dan breakpoint', 'Warna, tipografi, dan komponen dasar'],
                'menengah' => ['Design token dan konfigurasi tema', 'Komponen reusable tanpa duplikasi utility', 'State interaktif dan aksesibilitas'],
                'lanjut' => ['Design system multi-tema dan varian', 'Ekstraksi komponen dan konsistensi skala besar', 'Optimasi CSS produksi dan audit visual'],
            ],
        ],
        'rest-api-development' => [
            'language' => 'php',
            'paths' => [
                'pemula' => ['Resource, endpoint, dan HTTP method', 'Status code, JSON, dan validasi request', 'Dokumentasi kontrak API sederhana'],
                'menengah' => ['Pagination, filter, dan sorting resource', 'Autentikasi token dan kontrol akses', 'Versioning, idempotensi, dan pengujian kontrak'],
                'lanjut' => ['Rate limiting dan perlindungan API', 'Strategi kompatibilitas serta evolusi schema', 'Observabilitas, retry, dan ketahanan layanan'],
            ],
        ],
        'ui-ux-design' => [
            'language' => 'html',
            'paths' => [
                'pemula' => ['Riset pengguna dan perumusan masalah', 'User flow, wireframe, dan hierarki informasi', 'Prototipe interaktif dan evaluasi dasar'],
                'menengah' => ['Usability testing dan sintesis temuan', 'Design system, komponen, dan token', 'Aksesibilitas dan desain lintas perangkat'],
                'lanjut' => ['Eksperimen produk dan pengukuran pengalaman', 'Governance design system berskala tim', 'Audit aksesibilitas dan strategi perbaikan'],
            ],
        ],
        'cybersecurity' => [
            'language' => 'php',
            'paths' => [
                'pemula' => ['Model ancaman dan prinsip keamanan dasar', 'Validasi input dan encoding output', 'Autentikasi, sesi, dan hak akses'],
                'menengah' => ['Kontrol akses dan pencegahan IDOR', 'CSRF, XSS, dan query terparameterisasi', 'Manajemen rahasia dan dependency aman'],
                'lanjut' => ['Secure design review dan threat modeling', 'Logging audit, respons insiden, dan hardening', 'Pengujian keamanan pada pipeline pengembangan'],
            ],
        ],
        'artificial-intelligence' => [
            'language' => 'python',
            'paths' => [
                'pemula' => ['Masalah AI, data, dan baseline', 'Supervised learning dan pemisahan data', 'Metrik evaluasi model dasar'],
                'menengah' => ['Feature engineering dan validasi silang', 'Pemilihan model dan analisis kesalahan', 'Pipeline pelatihan yang dapat direproduksi'],
                'lanjut' => ['Monitoring drift dan siklus retraining', 'Evaluasi fairness, privasi, dan risiko model', 'Serving model dan observabilitas produksi'],
            ],
        ],
        'data-science' => [
            'language' => 'python',
            'paths' => [
                'pemula' => ['Struktur data dan inspeksi dataset', 'Pembersihan nilai hilang dan tipe data', 'Statistik deskriptif dan visualisasi awal'],
                'menengah' => ['Eksplorasi hubungan dan korelasi', 'Sampling, interval, dan uji hipotesis', 'Transformasi fitur dan pelaporan analisis'],
                'lanjut' => ['Eksperimen terkontrol dan bias sampling', 'Pipeline data dan validasi kualitas', 'Komunikasi insight dan reproduksibilitas analisis'],
            ],
        ],
        'mobile-development' => [
            'language' => 'dart',
            'paths' => [
                'pemula' => ['Dart dasar dan struktur proyek Flutter', 'Widget, layout, dan tema aplikasi', 'Navigasi dan state lokal sederhana'],
                'menengah' => ['Pemisahan layer dan state management', 'Integrasi REST API dan state loading', 'Form, validasi, dan pengujian widget'],
                'lanjut' => ['Performa rendering dan daftar data besar', 'Offline-first, cache, dan sinkronisasi', 'Arsitektur aplikasi dan pipeline rilis'],
            ],
        ],
        'cloud-devops' => [
            'language' => 'bash',
            'paths' => [
                'pemula' => ['Linux, shell, dan proses aplikasi', 'Jaringan dasar dan konfigurasi server', 'Docker image dan container pertama'],
                'menengah' => ['CI/CD dan strategi deployment aman', 'Monitoring, log, dan alert operasional', 'Backup, pemulihan, dan pengelolaan konfigurasi'],
                'lanjut' => ['Infrastructure as Code dan environment terpisah', 'Reliability, scaling, dan capacity planning', 'Incident response dan pengukuran SLO'],
            ],
        ],
    ];

    public function run(): void
    {
        $instructor = User::whereHas('role', fn ($query) => $query->where('name', 'instruktur'))
            ->orderBy('id')
            ->first();

        if (! $instructor) {
            throw new RuntimeException('Jalankan seeder role dan akun instruktur sebelum kurikulum tambahan.');
        }

        foreach (self::TRACKS as $categorySlug => $track) {
            $category = Category::where('slug', $categorySlug)->first();
            if (! $category) {
                throw new RuntimeException("Kategori {$categorySlug} belum ada. Jalankan CurriculumCategoriesSeeder terlebih dahulu.");
            }

            foreach ($track['paths'] as $level => $topics) {
                $this->seedCourse($category, $instructor, $level, $track['language'], $topics);
            }
        }

        $this->seedCoreBeginnerExercises($instructor);
    }

    /**
     * @param array<int, string> $topics
     */
    private function seedCourse(Category $category, User $instructor, string $level, string $language, array $topics): void
    {
        $levelLabels = ['pemula' => 'Pemula', 'menengah' => 'Menengah', 'lanjut' => 'Lanjut'];
        $courseSlug = $category->slug.'-'.$level;
        $course = Course::updateOrCreate(
            ['slug' => $courseSlug],
            [
                'category_id' => $category->id,
                'instructor_id' => $instructor->id,
                'title' => $category->name.' - Level '.$levelLabels[$level],
                'description' => $category->description.' Jalur '.$levelLabels[$level].' berisi tiga materi praktik, latihan editor, kuis pemahaman, dan proyek akhir.',
                'level' => $level,
                'is_premium' => $level !== 'pemula',
                'price' => 0,
                'status' => 'published',
                'duration_minutes' => 150,
            ],
        );

        foreach ($topics as $index => $topic) {
            $order = $index + 1;
            $module = Module::updateOrCreate(
                ['course_id' => $course->id, 'sort_order' => $order],
                [
                    'title' => sprintf('Bab %02d - %s', $order, $topic),
                    'description' => "Menerapkan {$topic} dalam konteks {$category->name}.",
                ],
            );
            $starterCode = $this->starterCode($language);
            $lesson = Lesson::updateOrCreate(
                ['course_module_id' => $module->id, 'sort_order' => 1],
                [
                    'title' => $topic,
                    'slug' => $courseSlug.'-bab-'.$order,
                    'content' => $this->lessonContent($category, $level, $topic, $language, $starterCode),
                    'duration_minutes' => 40,
                    'is_free' => true,
                ],
            );

            Exercise::updateOrCreate(
                ['lesson_id' => $lesson->id, 'title' => 'Praktik: '.$topic],
                [
                    'created_by' => $instructor->id,
                    'description' => "Bangun solusi kecil yang menunjukkan penerapan {$topic} untuk {$category->name}.",
                    'instructions' => $this->exerciseInstructions($category, $topic),
                    'difficulty' => ['pemula' => 'beginner', 'menengah' => 'intermediate', 'lanjut' => 'advanced'][$level],
                    'language' => $language,
                    'starter_code' => $starterCode,
                    'hint' => "Uraikan kebutuhan menjadi langkah kecil, lalu pastikan hasilnya menunjukkan konsep {$topic}.",
                    'solution' => null,
                    'sort_order' => 1,
                ],
            );
        }

        $this->seedQuiz($course, $category, $topics);
        $this->seedAssignment($course, $category, $instructor, $topics, $levelLabels[$level]);
    }

    private function lessonContent(Category $category, string $level, string $topic, string $language, string $starterCode): string
    {
        $levelText = match ($level) {
            'pemula' => 'membangun fondasi dan memahami istilah inti',
            'menengah' => 'menggabungkan beberapa konsep dan membangun solusi yang dapat diuji',
            default => 'membuat keputusan arsitektur, mengevaluasi risiko, dan menyiapkan solusi untuk penggunaan nyata',
        };

        return <<<MARKDOWN
## Hasil belajar
Setelah materi ini, Anda dapat menjelaskan dan mempraktikkan **{$topic}** dalam pekerjaan {$category->name}.

**Prasyarat:** {$levelText}. **Estimasi:** 40 menit.

## Konsep dan pendekatan
{$category->description} Pada bab ini, fokuskan perhatian pada {$topic}. Mulailah dari kebutuhan pengguna atau sistem, tentukan batasan yang relevan, pilih pendekatan yang sesuai, lalu jelaskan alasan di balik keputusan tersebut. Hindari menambahkan kompleksitas sebelum kebutuhan dan hasil yang diharapkan jelas.

## Contoh awal
Gunakan kerangka berikut sebagai titik mulai di editor {$language}. Sesuaikan isi, struktur, dan kasus uji agar benar-benar merepresentasikan kebutuhan latihan.

```{$language}
{$starterCode}
```

## Praktik terbimbing
1. Tulis satu kebutuhan terukur yang berkaitan dengan **{$topic}**.
2. Pecah pekerjaan menjadi perubahan kecil yang dapat diperiksa.
3. Implementasikan perubahan pada editor atau alat yang sesuai dengan teknologi ini.
4. Uji satu kondisi normal dan satu kondisi tepi; catat hasil serta keputusan yang diambil.

## Latihan mandiri
Kerjakan latihan interaktif **Praktik: {$topic}** di bawah materi. Kirim kode atau artefak dan jelaskan bagaimana hasilnya memenuhi kebutuhan serta kriteria pemeriksaan.

## Ringkasan dan referensi
Keberhasilan tidak hanya ditentukan oleh implementasi: solusi perlu dapat dijelaskan, diuji, dan ditinjau. Gunakan dokumentasi resmi {$category->name} sebagai rujukan ketika memeriksa detail API atau konfigurasi.
MARKDOWN;
    }

    private function exerciseInstructions(Category $category, string $topic): string
    {
        return <<<INSTRUCTIONS
Buat demonstrasi kecil untuk **{$topic}** pada konteks {$category->name}.

Kriteria penerimaan:
1. Nyatakan kebutuhan yang diselesaikan dan batasan yang dipilih.
2. Lengkapi kode awal dengan perubahan yang relevan terhadap topik.
3. Tunjukkan satu pengujian atau bukti hasil yang dapat diulang.
4. Sertakan catatan singkat tentang trade-off, aksesibilitas, keamanan, atau pemeliharaan yang relevan.

Untuk materi yang menggunakan alat visual atau alur kerja, kirimkan kode, konfigurasi, atau langkah reproduksi yang memungkinkan instruktur memeriksa hasilnya.
INSTRUCTIONS;
    }

    private function starterCode(string $language): string
    {
        return match ($language) {
            'html' => '<main>'."\n".'  <h1>Latihan</h1>'."\n".'  <p>Lengkapi demonstrasi konsep.</p>'."\n".'</main>',
            'css' => '.demo {'."\n".'  /* Tambahkan aturan sesuai kebutuhan latihan. */'."\n".'}',
            'javascript' => "function buildResult(input) {\n    // Implementasikan konsep latihan.\n    return input;\n}\n\nconsole.log(buildResult('contoh'));",
            'php' => "<?php\n\nfunction buildResult(string \$input): string\n{\n    // Implementasikan konsep latihan.\n    return \$input;\n}\n\necho buildResult('contoh');",
            'python' => "def build_result(value: str) -> str:\n    \"\"\"Implementasikan konsep latihan.\"\"\"\n    return value\n\n\nprint(build_result('contoh'))",
            'typescript' => "type Input = { value: string };\n\nfunction buildResult(input: Input): string {\n    // Implementasikan konsep latihan.\n    return input.value;\n}",
            'sql' => "-- Ubah query ini untuk menjawab kebutuhan latihan.\nSELECT 'contoh' AS hasil;",
            'dart' => "void main() {\n  // Implementasikan konsep latihan.\n  print('contoh');\n}",
            default => "#!/usr/bin/env bash\nset -euo pipefail\n\n# Tambahkan langkah yang relevan dengan latihan.\nprintf '%s\\n' 'contoh'",
        };
    }

    private function seedCoreBeginnerExercises(User $instructor): void
    {
        $coreCourses = [
            'html-fundamental-dari-nol' => 'html',
            'css-mastery-dari-nol' => 'css',
            'javascript-programming-dari-nol' => 'javascript',
            'php-programming-dari-nol' => 'php',
            'mysql-database-dari-nol' => 'sql',
            'laravel-framework-dari-nol' => 'php',
        ];

        foreach ($coreCourses as $courseSlug => $language) {
            $course = Course::where('slug', $courseSlug)->first();
            if (! $course) {
                throw new RuntimeException("Kursus inti {$courseSlug} belum ada. Jalankan CoreCurriculaSeeder terlebih dahulu.");
            }

            foreach ($course->modules()->with('lessons')->get()->flatMap->lessons as $lesson) {
                Exercise::updateOrCreate(
                    ['lesson_id' => $lesson->id, 'title' => 'Latihan interaktif: '.$lesson->title],
                    [
                        'created_by' => $instructor->id,
                        'description' => "Terapkan konsep {$lesson->title} dalam contoh kecil pada kursus {$course->title}.",
                        'instructions' => "Lengkapi kode awal agar menunjukkan konsep {$lesson->title}. Sertakan bukti uji yang dapat diulang dan jelaskan hasilnya. Instruktur akan memeriksa ketepatan konsep, keterbacaan, dan kesesuaian dengan kebutuhan.",
                        'difficulty' => 'beginner',
                        'language' => $language,
                        'starter_code' => $this->starterCode($language),
                        'hint' => "Baca kembali tujuan pelajaran {$lesson->title}, lalu implementasikan satu perubahan yang dapat diuji.",
                        'solution' => null,
                        'sort_order' => 1,
                    ],
                );
            }
        }
    }

    /**
     * @param array<int, string> $topics
     */
    private function seedQuiz(Course $course, Category $category, array $topics): void
    {
        $quiz = Quiz::updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Kuis praktik '.$category->name.' - '.$course->level],
            [
                'description' => 'Periksa pemahaman konsep utama dari setiap bab sebelum mengumpulkan proyek akhir.',
                'type' => 'quiz',
                'duration_minutes' => 15,
                'passing_grade' => 70,
                'attempt_limit' => 3,
                'shuffle_questions' => true,
            ],
        );

        foreach ($topics as $index => $topic) {
            $question = Question::firstOrCreate(
                ['quiz_id' => $quiz->id, 'question_text' => "Fokus utama Bab ".($index + 1)." adalah apa?"],
                [
                    'type' => 'multiple_choice',
                    'points' => 1,
                    'explanation' => "Bab ".($index + 1)." membahas {$topic} dalam konteks {$category->name}.",
                ],
            );

            if (! $question->options()->exists()) {
                $otherTopics = array_values(array_filter($topics, fn (string $candidate): bool => $candidate !== $topic));
                foreach ([
                    ["Menerapkan {$topic} sesuai kebutuhan dan kriteria uji", true],
                    ["Mengganti topik dengan {$otherTopics[0]}", false],
                    ["Mengganti topik dengan {$otherTopics[1]}", false],
                ] as [$text, $isCorrect]) {
                    $question->options()->create(['option_text' => $text, 'is_correct' => $isCorrect]);
                }
            }
        }
    }

    /**
     * @param array<int, string> $topics
     */
    private function seedAssignment(
        Course $course,
        Category $category,
        User $instructor,
        array $topics,
        string $levelLabel,
    ): void {
        Assignment::updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Proyek Akhir: '.$category->name.' - '.$levelLabel],
            [
                'created_by' => $instructor->id,
                'description' => "Bangun proyek portofolio yang menerapkan ketiga topik: {$topics[0]}, {$topics[1]}, dan {$topics[2]}.\n\nPengumpulan harus memuat:\n1. Pernyataan masalah, pengguna, dan batasan.\n2. Implementasi atau artefak yang dapat diperiksa.\n3. Langkah uji dan hasil yang dapat direproduksi.\n4. README singkat berisi keputusan desain, risiko, dan hal yang dapat dikembangkan berikutnya.\n\nRubrik (100 poin): ketepatan solusi 30; penerapan konsep 25; pengujian dan bukti 20; kualitas dan aksesibilitas 15; dokumentasi 10. Kirim berkas proyek melalui halaman pengumpulan tugas untuk dinilai instruktur.",
                'due_at' => null,
                'max_score' => 100,
            ],
        );
    }
}
