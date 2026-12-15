<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CurriculumCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'html-fundamental',
                'HTML Fundamental',
                'Menyusun struktur halaman web dengan HTML semantik, formulir, tabel, aksesibilitas, dan praktik SEO dasar.',
            ],
            [
                'css-mastery',
                'CSS Mastery',
                'Mendesain tampilan web dengan selektor, tipografi, box model, Flexbox, Grid, responsivitas, dan animasi.',
            ],
            [
                'javascript-programming',
                'JavaScript Programming',
                'Membangun interaksi web dengan JavaScript, struktur data, fungsi, DOM, event, dan komunikasi API.',
            ],
            [
                'php-programming',
                'PHP Programming',
                'Mempelajari pemrograman sisi server dengan PHP, pemrosesan formulir, sesi, pemrograman berorientasi objek, dan PDO.',
            ],
            [
                'laravel-framework',
                'Laravel Framework',
                'Membangun aplikasi web dengan routing, controller, Blade, migration, Eloquent, autentikasi, API, dan pengujian Laravel.',
            ],
            [
                'python-programming',
                'Python Programming',
                'Mempelajari dasar Python, struktur data, fungsi, pemrograman berorientasi objek, dan pengolahan berkas.',
            ],
            [
                'mysql-database',
                'MySQL Database',
                'Merancang database relasional dan menggunakan SQL, JOIN, indeks, relasi, serta transaksi dengan MySQL.',
            ],
            [
                'bootstrap-5',
                'Bootstrap 5',
                'Membuat antarmuka responsif menggunakan sistem grid dan komponen Bootstrap 5.',
            ],
            [
                'react-fundamentals',
                'React.js',
                'Membangun antarmuka berbasis komponen dengan JSX, props, state, hooks, routing, dan integrasi API.',
            ],
            [
                'nodejs',
                'Node.js',
                'Membangun aplikasi server dan REST API dengan Node.js, npm, Express, middleware, dan routing.',
            ],
            [
                'git-dan-github',
                'Git & GitHub',
                'Mengelola versi kode dan kolaborasi proyek menggunakan Git, branch, remote, serta alur kerja GitHub.',
            ],
            [
                'typescript',
                'TypeScript',
                'Menambahkan sistem tipe pada JavaScript dengan tipe dasar, interface, class, dan generics.',
            ],
            [
                'tailwind-css',
                'Tailwind CSS',
                'Membangun antarmuka dengan utility classes, layout responsif, tipografi, dan tema gelap.',
            ],
            [
                'rest-api-development',
                'REST API Development',
                'Merancang API HTTP dengan resource, method, status code, validasi, autentikasi, pengujian, dan keamanan.',
            ],
            [
                'ui-ux-design',
                'UI/UX Design',
                'Menerapkan prinsip desain, user flow, wireframe, prototipe, dan design system untuk produk digital.',
            ],
            [
                'cybersecurity',
                'Cybersecurity',
                'Memahami dasar keamanan aplikasi, autentikasi, otorisasi, perlindungan input, dan praktik OWASP.',
            ],
            [
                'artificial-intelligence',
                'Artificial Intelligence',
                'Mengenal dasar AI, machine learning, evaluasi model, neural network, dan integrasi layanan AI.',
            ],
            [
                'data-science',
                'Data Science',
                'Mengolah dan menganalisis data menggunakan Python, pembersihan data, statistik, dan visualisasi.',
            ],
            [
                'mobile-development',
                'Mobile Development',
                'Mengenal pengembangan aplikasi mobile dengan Flutter, Dart, widget, navigasi, API, dan pengujian.',
            ],
            [
                'cloud-devops',
                'Cloud & DevOps',
                'Mempelajari Linux, server, jaringan, Docker, CI/CD, deployment, monitoring, dan backup.',
            ],
        ];

        foreach ($categories as [$slug, $name, $description]) {
            $category = Category::withTrashed()->firstOrNew(['slug' => $slug]);

            if ($category->exists && $category->trashed()) {
                $category->restore();
            }

            $category->fill([
                'name' => $name,
                'description' => $description,
                'is_active' => true,
            ])->save();
        }
    }
}
