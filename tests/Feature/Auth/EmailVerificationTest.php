<?php

namespace Tests\Feature\Auth;

use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_verification_screen_can_be_rendered(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'verify-me@example.test']);

        $response = $this->actingAs($user)->get('/verify-email');

        $response->assertStatus(200)
            ->assertSee('Akun yang sedang masuk:')
            ->assertSee('verify-me@example.test');
    }

    public function test_local_log_mailer_warns_that_verification_email_is_not_delivered(): void
    {
        config(['mail.default' => 'log']);
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get('/verify-email')
            ->assertOk()
            ->assertSee('Email belum dikirim ke inbox');

        $this->post(route('verification.send'))
            ->assertRedirect()
            ->assertSessionHas('status', 'verification-link-logged');

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_smtp_transport_failure_returns_a_clear_message_instead_of_server_error(): void
    {
        $user = User::factory()->unverified()->create();
        $failingUser = \Mockery::mock($user)->makePartial();
        $failingUser->shouldReceive('hasVerifiedEmail')->once()->andReturnFalse();
        $failingUser->shouldReceive('sendEmailVerificationNotification')
            ->once()
            ->andThrow(new TransportException('SMTP authentication failed.'));

        $this->actingAs($failingUser)
            ->post(route('verification.send'))
            ->assertRedirect()
            ->assertSessionHas('status', 'verification-link-failed');

        $this->actingAs($user)
            ->withSession(['status' => 'verification-link-failed'])
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Server email menolak pengiriman');
    }

    public function test_email_can_be_verified(): void
    {
        $user = User::factory()->unverified()->create();

        Event::fake();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        Event::assertDispatched(Verified::class);
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $response->assertRedirect(route('dashboard', absolute: false).'?verified=1');
    }

    public function test_email_is_not_verified_with_invalid_hash(): void
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1('wrong-email')]
        );

        $this->actingAs($user)->get($verificationUrl);

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_verification_link_for_another_signed_in_account_shows_actionable_message(): void
    {
        $recipient = User::factory()->unverified()->create();
        $otherUser = User::factory()->unverified()->create();
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $recipient->id, 'hash' => sha1($recipient->email)]
        );

        $this->actingAs($otherUser)
            ->get($verificationUrl)
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('status', 'verification-link-account-mismatch');

        $this->actingAs($otherUser)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Tautan ini ditujukan untuk akun lain')
            ->assertSee($otherUser->email);

        $this->assertFalse($recipient->fresh()->hasVerifiedEmail());
        $this->assertFalse($otherUser->fresh()->hasVerifiedEmail());
    }

    public function test_unverified_administrator_is_redirected_to_email_verification_before_dashboard_access(): void
    {
        $role = Role::create(['name' => 'administrator']);
        $user = User::factory()->unverified()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('verification.notice'));
    }
}
