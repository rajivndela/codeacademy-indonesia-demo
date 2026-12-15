<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentLog;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class PaymentWebhookController extends Controller
{
    public function handle(Request $request): Response
    {
        $secret = config('services.payment.webhook_secret');
        abort_unless(is_string($secret) && $secret !== '', 503, 'Webhook payment belum dikonfigurasi.');

        $signature = (string) $request->header('X-Webhook-Signature', '');
        $expected = hash_hmac('sha256', $request->getContent(), $secret);
        abort_unless(hash_equals($expected, $signature), 401, 'Signature webhook tidak valid.');

        $data = $request->validate([
            'transaction_id' => ['required','integer','exists:transactions,id'],
            'status' => ['required','in:paid,failed,expired,refunded'],
            'provider_reference' => ['required','string','max:255'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $transaction = Transaction::lockForUpdate()->findOrFail($data['transaction_id']);
            $oldStatus = $transaction->status;
            $transaction->update([
                'status' => $data['status'],
                'provider_reference' => $data['provider_reference'],
                'provider' => 'gateway',
                'provider_payload' => $request->all(),
                'paid_at' => $data['status'] === 'paid' ? now() : null,
            ]);

            PaymentLog::create([
                'transaction_id' => $transaction->id,
                'event' => 'gateway_' . $data['status'],
                'payload' => $request->all(),
                'source' => 'gateway',
            ]);

            if ($data['status'] === 'paid' && $transaction->plan) {
                Subscription::where('user_id',$transaction->user_id)
                    ->where('plan_id',$transaction->plan_id)
                    ->whereIn('status',['pending','active'])
                    ->update([
                        'status' => 'active',
                        'starts_at' => now(),
                        'ends_at' => now()->addDays($transaction->plan->duration_days),
                    ]);
            }

            AuditLog::create([
                'action' => 'gateway_payment_' . $data['status'],
                'entity_type' => Transaction::class,
                'entity_id' => $transaction->id,
                'old_values' => ['status' => $oldStatus],
                'new_values' => ['status' => $data['status']],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return response('',204);
    }
}
