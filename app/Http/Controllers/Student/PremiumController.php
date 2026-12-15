<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\PaymentLog;
use App\Models\Subscription;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PremiumController extends Controller
{
    public function index(Request $request): View
    {
        $plans = Plan::where('is_active', true)->orderBy('price')->get();
        $subscription = Subscription::where('user_id', $request->user()->id)
            ->whereIn('status', ['active','pending'])
            ->latest()
            ->first();
        $transactions = Transaction::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);
        return view('student.premium.index', compact('plans','subscription','transactions'));
    }

    public function checkout(Request $request, Plan $plan): RedirectResponse
    {
        abort_unless($plan->is_active, 404);
        abort_if($plan->billing_cycle === 'free', 422, 'Paket Free tidak memerlukan checkout.');

        $invoice = 'CA-' . now()->format('Ymd') . '-' . strtoupper(Str::random(8));

        DB::transaction(function () use ($request, $plan, $invoice) {
            $subscription = Subscription::create([
                'user_id' => $request->user()->id,
                'plan_id' => $plan->id,
                'status' => 'pending',
            ]);

            $transaction = Transaction::create([
                'user_id' => $request->user()->id,
                'plan_id' => $plan->id,
                'subscription_id' => $subscription->id,
                'invoice_number' => $invoice,
                'payment_method' => 'Menunggu konfigurasi payment gateway',
                'provider' => null,
                'amount' => $plan->price,
                'status' => 'pending',
            ]);

            PaymentLog::create([
                'transaction_id' => $transaction->id,
                'event' => 'checkout_created',
                'payload' => ['subscription_id' => $subscription->id],
                'source' => 'checkout',
            ]);
        });

        return redirect()->route('student.premium.index')
            ->with('warning', 'Checkout dibuat dengan status pending. Aktifkan langganan hanya setelah webhook/payment gateway diverifikasi.');
    }

    public function cancel(Request $request): RedirectResponse
    {
        Subscription::where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        return back()->with('success', 'Langganan dibatalkan.');
    }
}
