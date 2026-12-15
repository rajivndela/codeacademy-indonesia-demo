<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <p class="small text-success fw-semibold text-uppercase mb-1">Akun belajar</p>
                <h2 class="h4 mb-0 text-white">Riwayat transaksi</h2>
            </div>
            <a href="{{ route('student.premium.index') }}" class="btn btn-outline-success">Lihat paket premium</a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="card border-secondary text-white" style="background:#101713">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Paket</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td class="font-monospace">{{ $transaction->invoice_number }}</td>
                                <td>{{ $transaction->plan?->name ?? 'Paket tidak tersedia' }}</td>
                                <td>Rp{{ number_format($transaction->amount, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $statusClasses = [
                                            'paid' => 'bg-success',
                                            'pending' => 'bg-warning text-dark',
                                            'failed' => 'bg-danger',
                                            'expired' => 'bg-secondary',
                                            'refunded' => 'bg-info text-dark',
                                        ];
                                    @endphp
                                    <span class="badge {{ $statusClasses[$transaction->status] ?? 'bg-secondary' }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                                <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    @if($transaction->paid_at)
                                        Dibayar {{ $transaction->paid_at->format('d M Y') }}
                                    @else
                                        {{ $transaction->payment_method ?: 'Belum dibayar' }}
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-5">
                                    Belum ada transaksi. Pilih paket belajar untuk melihat riwayat pembayaran di sini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($transactions->hasPages())
            <div class="mt-3">{{ $transactions->links() }}</div>
        @endif
    </div>
</x-app-layout>
