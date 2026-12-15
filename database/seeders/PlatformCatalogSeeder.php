<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class PlatformCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('role', fn ($query) => $query->where('name', 'administrator'))
            ->orderBy('id')
            ->first();

        if (! $admin) {
            throw new RuntimeException('Buat akun administrator sebelum menyiapkan katalog platform.');
        }

        foreach ([
            [
                'slug' => 'free',
                'name' => 'Free',
                'description' => 'Akses kursus gratis dan latihan dasar.',
                'billing_cycle' => 'free',
                'price' => 0,
                'duration_days' => 0,
            ],
            [
                'slug' => 'premium-bulanan',
                'name' => 'Premium Bulanan',
                'description' => 'Akses kursus premium selama 30 hari.',
                'billing_cycle' => 'monthly',
                'price' => 50000,
                'duration_days' => 30,
            ],
            [
                'slug' => 'premium-tahunan',
                'name' => 'Premium Tahunan',
                'description' => 'Akses kursus premium selama 365 hari.',
                'billing_cycle' => 'yearly',
                'price' => 500000,
                'duration_days' => 365,
            ],
        ] as $plan) {
            if (! Plan::withTrashed()->where('slug', $plan['slug'])->exists()) {
                Plan::create($plan + ['is_active' => true]);
            }
        }

        foreach ([
            'site_name' => 'CodeAcademy Indonesia',
            'site_tagline' => 'Belajar coding. Bangun masa depan.',
            'seo_description' => 'Belajar pemrograman melalui materi terstruktur, latihan, dan progres belajar.',
            'footer_text' => 'CodeAcademy Indonesia',
            'payment_provider' => 'belum dikonfigurasi',
        ] as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        if (! Article::withTrashed()->where('slug', 'panduan-memulai-belajar-coding')->exists()) {
            Article::create([
                'author_id' => $admin->id,
                'title' => 'Panduan Memulai Belajar Coding dari Nol',
                'slug' => 'panduan-memulai-belajar-coding',
                'excerpt' => 'Rencana sederhana untuk memilih topik, berlatih konsisten, dan membangun proyek pertama.',
                'content' => <<<'MARKDOWN'
## Mulai dari tujuan yang kecil
Belajar coding lebih mudah ketika Anda memiliki tujuan praktis. Pilih satu hal sederhana yang ingin dibuat, misalnya halaman profil, daftar tugas, atau program pencatat pengeluaran. Tujuan yang jelas membantu memilih materi yang relevan dan mengukur kemajuan.

## Pilih jalur dan bangun fondasi
Untuk web, pelajari HTML untuk struktur, CSS untuk tampilan, lalu JavaScript untuk interaksi. Untuk jalur lain, pilih satu bahasa dan ikuti materi dasarnya secara berurutan. Hindari berpindah teknologi setiap kali menemui konsep yang terasa sulit.

## Berlatih dengan perubahan kecil
Setelah mempelajari konsep, tulis ulang contohnya, ubah satu bagian, lalu amati hasilnya. Ketika terjadi kesalahan, baca pesan yang muncul, sederhanakan kasusnya, dan uji satu perubahan pada satu waktu. Catatan singkat tentang masalah dan solusinya akan membantu saat mengulang materi.

## Buat proyek yang bisa diperiksa
Gabungkan konsep yang sudah dipelajari dalam proyek kecil. Simpan kode dengan nama yang jelas, tulis cara menjalankannya, dan minta orang lain mencoba. Perbaiki satu masalah berdasarkan umpan balik sebelum menambah fitur baru.

## Jaga ritme yang realistis
Jadwalkan sesi belajar singkat yang dapat dilakukan secara rutin. Tandai materi yang telah selesai dan kembali ke topik yang belum dipahami. Kemajuan datang dari latihan yang konsisten, bukan dari mencoba menghafal semua sintaks sekaligus.

**Langkah berikutnya:** pilih satu kursus pemula, selesaikan pelajaran pertamanya, lalu praktikkan konsepnya dalam proyek kecil.
MARKDOWN,
                'status' => 'draft',
                'published_at' => null,
            ]);
        }
    }
}
