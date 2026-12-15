<?php

namespace Tests\Feature\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        Notification::fake();
        Role::create(['name' => 'siswa']);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'username' => 'testuser',
            'phone' => '081234567890',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => '1',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'test@example.com')->firstOrFail();
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);
        $this->get(route('dashboard'))->assertRedirect(route('verification.notice'));
    }

    public function test_registration_creates_a_missing_student_role_before_creating_the_account(): void
    {
        Notification::fake();
        Role::create(['name' => 'administrator']);
        Role::create(['name' => 'instruktur']);

        $response = $this->post('/register', [
            'name' => 'New Student',
            'username' => 'newstudent',
            'phone' => '081234567890',
            'email' => 'newstudent@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $user = User::where('email', 'newstudent@example.com')->firstOrFail();
        $studentRole = Role::where('name', 'siswa')->firstOrFail();
        $this->assertSame($studentRole->id, $user->role_id);
        $this->assertSame('siswa', $user->role->name);
    }
}
