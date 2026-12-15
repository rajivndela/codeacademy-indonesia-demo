<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoSafetyTest extends TestCase
{
    use RefreshDatabase;

    public function test_server_side_code_execution_is_disabled(): void
    {
        $role = Role::create(['name' => 'siswa']);
        $student = User::factory()->create([
            'role_id' => $role->id,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($student)
            ->postJson('/siswa/editor/run', [
                'language' => 'python',
                'code' => 'print("demo")',
            ])
            ->assertStatus(503)
            ->assertJson([
                'status' => 'unavailable',
                'message' => 'Eksekusi server-side dinonaktifkan pada demo publik. HTML, CSS, dan JavaScript tetap dapat dicoba di preview browser.',
            ]);
    }

    public function test_demo_registration_auto_verifies_without_sending_email(): void
    {
        config(['demo.auto_verify_registrations' => true]);

        $response = $this->post('/register', [
            'name' => 'Demo Student',
            'username' => 'demo-student',
            'phone' => '0000000000',
            'email' => 'demo-student@example.invalid',
            'terms' => '1',
            'password' => 'DemoPass123!',
            'password_confirmation' => 'DemoPass123!',
        ]);

        $user = User::where('email', 'demo-student@example.invalid')->firstOrFail();

        $this->assertNotNull($user->email_verified_at);
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_demo_seeder_adds_sample_catalog_without_default_login_accounts(): void
    {
        config(['app.env' => 'production']);
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->assertDatabaseHas('courses', ['slug' => 'html-fundamental-dari-nol']);
        $this->assertDatabaseHas('plans', ['slug' => 'free']);
        $this->assertDatabaseMissing('users', ['email' => 'admin@codeacademy.test']);
        $this->assertDatabaseMissing('users', ['email' => 'siswa@codeacademy.test']);
        $instructor = User::where('email', 'instruktur@codeacademy.test')->firstOrFail();
        $this->assertFalse(Hash::check('password', $instructor->password));
    }

    public function test_public_home_page_renders_seeded_demo_catalog(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('HTML Fundamental')
            ->assertSee('Premium Bulanan');
    }
}
