<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\PaymentLog;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\User;
use App\Notifications\PlatformNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ManagementController extends Controller
{
    public function transactions(): View
    {
        return view('admin.transactions.index', [
            'transactions' => Transaction::with(['user','plan'])->latest()->paginate(15),
        ]);
    }

    public function verifyPayment(Request $request, Transaction $transaction): RedirectResponse
    {
        $request->validate([
            'provider_reference' => ['required','string','max:255','unique:transactions,provider_reference,' . $transaction->id],
            'payment_method' => ['required','string','max:50'],
        ]);

        if ($transaction->status === 'paid') {
            return back()->with('warning','Transaksi sudah berstatus paid.');
        }

        DB::transaction(function () use ($request, $transaction) {
            $transaction->update([
                'status' => 'paid',
                'provider_reference' => $request->provider_reference,
                'payment_method' => $request->payment_method,
                'provider' => 'manual-admin',
                'paid_at' => now(),
                'provider_payload' => ['verified_by' => auth()->id(), 'verified_at' => now()->toISOString()],
            ]);

            PaymentLog::create([
                'transaction_id' => $transaction->id,
                'event' => 'admin_payment_verified',
                'payload' => ['verified_by' => auth()->id()],
                'source' => 'admin',
            ]);

            if ($transaction->plan) {
                Subscription::where('user_id', $transaction->user_id)
                    ->where('plan_id', $transaction->plan_id)
                    ->where('status','pending')
                    ->update([
                        'status' => 'active',
                        'starts_at' => now(),
                        'ends_at' => now()->addDays($transaction->plan->duration_days),
                    ]);
            }

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'transaction_verified',
                'entity_type' => Transaction::class,
                'entity_id' => $transaction->id,
                'new_values' => ['status' => 'paid'],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return back()->with('success','Pembayaran diverifikasi dan langganan diaktifkan.');
    }

    public function audit(): View
    {
        return view('admin.audit.index', [
            'logs' => AuditLog::with('user')->latest()->paginate(20),
        ]);
    }

    public function settings(): View
    {
        $settings = Setting::pluck('value','key');
        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $keys = [
            'site_name','site_tagline','site_email','site_phone','maintenance_mode',
            'seo_description','footer_text','payment_provider',
        ];
        foreach ($keys as $key) {
            Setting::updateOrCreate(['key' => $key], [
                'value' => $key === 'maintenance_mode'
                    ? ($request->boolean($key) ? '1' : '0')
                    : (string) $request->input($key, ''),
            ]);
        }
        return back()->with('success','Pengaturan website berhasil disimpan.');
    }

    public function reports(): View
    {
        return view('admin.reports.index', [
            'totalUsers' => \App\Models\User::count(),
            'totalCourses' => Course::count(),
            'totalEnrollments' => Enrollment::count(),
            'paidTransactions' => Transaction::where('status','paid')->count(),
            'revenue' => Transaction::where('status','paid')->sum('amount'),
            'activeSubscriptions' => Subscription::where('status','active')->count(),
        ]);
    }

    public function notifications(): View
    {
        return view('admin.notifications.index');
    }

    public function sendNotification(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:150'],
            'message' => ['required','string','max:1000'],
        ]);
        foreach (User::whereNotNull('email')->get() as $user) {
            $user->notify(new PlatformNotification($data['title'], $data['message']));
        }
        return back()->with('success','Notifikasi berhasil dikirim.');
    }
}
