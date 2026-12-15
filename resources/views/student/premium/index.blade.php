<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0 text-white">Paket Premium</h2>
    </x-slot>

    <div class="container py-4">
        @if (session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="alert alert-warning" role="status">
            Paket Premium membuka kursus level menengah dan lanjut. Payment gateway belum terhubung; checkout saat ini hanya berstatus pending dan tidak mengaktifkan akses Premium.
        </div>

        @if ($subscription)
            <div class="card border-secondary text-white mb-4" style="background:#101713">
                <div class="card-body">
                    <h3 class="h5">Langganan Anda</h3>
                    <p class="mb-1">
                        {{ $subscription->plan->name }}
                        <span class="badge bg-secondary">{{ ucfirst($subscription->status) }}</span>
                    </p>

                    @if ($subscription->ends_at)
                        <small class="text-secondary">Berakhir {{ $subscription->ends_at->format('d M Y') }}</small>
                    @endif

                    @if ($subscription->status === 'active')
                        <form method="POST" action="{{ route('student.premium.cancel') }}" class="mt-3">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm" type="submit">Batalkan Langganan</button>
                        </form>
                    @endif
                </div>
            </div>
        @endif

        <div class="row g-3">
            @foreach ($plans as $plan)
                <div class="col-md-4">
                    <article class="card h-100 border-secondary text-white" style="background:#101713">
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5">{{ $plan->name }}</h3>
                            <p class="text-secondary">{{ $plan->description }}</p>
                            <p class="h3 text-success mt-auto">
                                {{ $plan->billing_cycle === 'free' ? 'Gratis' : 'Rp'.number_format($plan->price, 0, ',', '.') }}
                            </p>

                            @if ($plan->billing_cycle !== 'free')
                                <form method="POST" action="{{ route('student.premium.checkout', $plan) }}" class="mt-3">
                                    @csrf
                                    <button class="btn btn-success w-100" type="submit">Checkout</button>
                                </form>
                            @else
                                <a href="{{ route('courses.index') }}" class="btn btn-outline-light w-100 mt-3">Lihat Kursus Gratis</a>
                            @endif
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <section class="card border-secondary text-white mt-4" style="background:#101713">
            <div class="card-body">
                <h3 class="h5">Riwayat Transaksi</h3>

                @forelse ($transactions as $transaction)
                    <div class="border-bottom border-secondary py-2 d-flex justify-content-between">
                        <span>
                            {{ $transaction->invoice_number }}<br>
                            <small class="text-secondary">Rp{{ number_format($transaction->amount, 0, ',', '.') }}</small>
                        </span>
                        <span class="badge {{ $transaction->status === 'paid' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Belum ada transaksi.</p>
                @endforelse

                <div class="mt-3">{{ $transactions->links() }}</div>
            </div>
        </section>
    </div>
</x-app-layout>
