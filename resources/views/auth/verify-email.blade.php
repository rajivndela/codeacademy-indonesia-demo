<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Sebelum melanjutkan, verifikasi alamat email dengan membuka tautan yang baru saja kami kirim. Jika belum menerima email, kami dapat mengirimkannya kembali.') }}
    </div>

    <div class="mb-4 text-sm text-gray-600">
        Akun yang sedang masuk: <strong>{{ auth()->user()->email }}</strong>
    </div>

    @if (config('mail.default') === 'log')
        <div class="mb-4 rounded-md bg-amber-100 p-3 text-sm text-amber-900" role="alert">
            Email belum dikirim ke inbox: aplikasi memakai mailer lokal <code>log</code>. Atur SMTP di file <code>.env</code>, lalu jalankan <code>php artisan config:clear</code>.
        </div>
    @endif

    @if (session('status') == 'verification-link-logged')
        <div class="mb-4 font-medium text-sm text-amber-800" role="status">
            Tautan verifikasi hanya dicatat ke <code>storage/logs/laravel.log</code>; email belum dikirim ke inbox.
        </div>
    @elseif (session('status') == 'verification-link-failed')
        <div class="mb-4 rounded-md bg-red-100 p-3 text-sm text-red-800" role="alert">
            Server email menolak pengiriman. Periksa konfigurasi SMTP atau hubungi administrator. Pastikan alamat pengirim dan App Password benar, lalu coba lagi.
        </div>
    @elseif (session('status') == 'verification-link-account-mismatch')
        <div class="mb-4 rounded-md bg-red-100 p-3 text-sm text-red-800" role="alert">
            Tautan ini ditujukan untuk akun lain. Keluar, masuk menggunakan akun email penerima tautan, lalu buka tautan terbaru dari email tersebut.
        </div>
    @elseif (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('Tautan verifikasi baru telah dikirim ke alamat email Anda.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Kirim ulang email verifikasi') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ __('Keluar') }}
            </button>
        </form>
    </div>
</x-guest-layout>
