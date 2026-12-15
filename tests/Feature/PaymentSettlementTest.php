<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentSettlementTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_open_premium_page_and_see_payment_status(): void
    {
        $this->seed(DatabaseSeeder::class);
        $student = User::where('email', 'siswa@codeacademy.test')->firstOrFail();

        $this->actingAs($student)
            ->get(route('student.premium.index'))
            ->assertOk()
            ->assertSee('Paket Premium')
            ->assertSee('Payment gateway belum terhubung')
            ->assertSee('Premium Bulanan')
            ->assertSee('Rp50.000')
            ->assertSee('Rp500.000');
    }

    public function test_checkout_links_a_pending_transaction_without_activating_the_subscription(): void
    {
        $this->seed(DatabaseSeeder::class);
        $student = User::where('email', 'siswa@codeacademy.test')->firstOrFail();
        $plan = Plan::where('slug', 'premium-bulanan')->firstOrFail();

        $this->actingAs($student)
            ->post(route('student.premium.checkout', $plan))
            ->assertRedirect(route('student.premium.index'))
            ->assertSessionHas('warning');

        $subscription = Subscription::where('user_id', $student->id)->firstOrFail();
        $transaction = Transaction::where('user_id', $student->id)->firstOrFail();

        $this->assertSame('pending', $subscription->status);
        $this->assertSame($subscription->id, $transaction->subscription_id);
        $this->assertSame('pending', $transaction->status);
        $this->assertSame(50000, (int) $transaction->amount);
        $this->assertFalse($student->fresh()->hasActivePremium());
    }
}
