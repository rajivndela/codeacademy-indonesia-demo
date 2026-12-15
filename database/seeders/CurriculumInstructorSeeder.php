<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class CurriculumInstructorSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('name', 'instruktur')->first();
        if ($role && $role->users()->exists()) {
            return;
        }

        if (! $this->command) {
            throw new RuntimeException(
                'Belum ada akun instruktur. Jalankan FullCurriculaSeeder melalui Artisan agar akun dapat dibuat secara interaktif.',
            );
        }

        $email = Str::lower(trim((string) $this->command->ask(
            'Email akun instruktur',
            'instruktur@gmail.com',
        )));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Email instruktur tidak valid. Jalankan seeder kembali dengan email yang benar.');
        }

        $existingUser = User::where('email', $email)->first();
        if ($existingUser) {
            throw new RuntimeException(
                'Email tersebut sudah digunakan akun non-instruktur. Tidak ada akun yang diubah; gunakan email lain atau tetapkan role instruktur secara terpisah.',
            );
        }

        $name = trim((string) $this->command->ask('Nama instruktur', 'Instruktur CodeAcademy'));
        $password = (string) $this->command->secret('Password akun instruktur (minimal 8 karakter)');
        if (strlen($password) < 8) {
            throw new RuntimeException('Password harus berisi minimal 8 karakter. Tidak ada akun yang dibuat.');
        }

        $role ??= Role::firstOrCreate(['name' => 'instruktur']);
        $usernameBase = Str::slug(Str::before($email, '@')) ?: 'instruktur';
        $username = $usernameBase;
        for ($suffix = 2; User::where('username', $username)->exists(); $suffix++) {
            $username = $usernameBase.'-'.$suffix;
        }

        $instructor = User::create([
            'name' => $name !== '' ? $name : 'Instruktur CodeAcademy',
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role_id' => $role->id,
        ]);
        $instructor->sendEmailVerificationNotification();
    }
}
