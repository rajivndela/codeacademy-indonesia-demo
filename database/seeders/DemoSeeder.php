<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $instructorRole = Role::firstOrCreate(['name' => 'instruktur']);
        $instructor = User::firstOrCreate(
            ['email' => 'instruktur@codeacademy.test'],
            [
                'name' => 'Instruktur Demo',
                'username' => 'instruktur',
                'password' => Str::random(64),
                'role_id' => $instructorRole->id,
            ],
        );
        $instructor->forceFill(['email_verified_at' => now()])->save();

        if (config('app.env') === 'testing') {
            foreach ([
                ['administrator', 'Administrator CodeAcademy', 'admin', 'admin@codeacademy.test'],
                ['siswa', 'Siswa Demo', 'siswa', 'siswa@codeacademy.test'],
            ] as [$roleName, $name, $username, $email]) {
                $role = Role::firstOrCreate(['name' => $roleName]);
                $user = User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'username' => $username,
                        'password' => Str::random(64),
                        'role_id' => $role->id,
                    ],
                );
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        }

        $this->call([
            CurriculumCategoriesSeeder::class,
            CoreCurriculaSeeder::class,
        ]);

        foreach ([
            ['free', 'Free', 'Akses kursus gratis dan latihan dasar.', 'free', 0, 0],
            ['premium-bulanan', 'Premium Bulanan', 'Akses materi Premium selama 30 hari.', 'monthly', 50000, 30],
            ['premium-tahunan', 'Premium Tahunan', 'Akses materi Premium selama 365 hari.', 'yearly', 500000, 365],
        ] as [$slug, $name, $description, $billingCycle, $price, $durationDays]) {
            Plan::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => $description,
                    'billing_cycle' => $billingCycle,
                    'price' => $price,
                    'duration_days' => $durationDays,
                    'is_active' => true,
                ],
            );
        }

        foreach ([
            'site_name' => 'CodeAcademy Indonesia',
            'site_tagline' => 'Learn to Code. Build Your Future.',
            'site_email' => 'demo@example.invalid',
            'site_phone' => '',
            'maintenance_mode' => '0',
            'seo_description' => 'Demo publik platform belajar pemrograman CodeAcademy Indonesia.',
            'footer_text' => 'CodeAcademy Indonesia — Demo',
            'payment_provider' => 'belum dikonfigurasi',
        ] as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
