<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        try {
            $request->user()->sendEmailVerificationNotification();
        } catch (TransportExceptionInterface $exception) {
            Log::warning('Email verifikasi gagal dikirim melalui transport email.', [
                'user_id' => $request->user()->getKey(),
                'exception' => $exception::class,
            ]);

            return back()->with('status', 'verification-link-failed');
        }

        $status = config('mail.default') === 'log'
            ? 'verification-link-logged'
            : 'verification-link-sent';

        return back()->with('status', $status);
    }
}
