<x-app-layout>
    <x-slot name="header"><h2 class="h4 mb-0 text-white">Paket Premium</h2></x-slot>
    <div class="container-fluid py-4"><div class="d-flex justify-content-end mb-3"><a href="{{ route('admin.plans.create') }}" class="btn btn-success">Tambah Paket</a></div>
        <div class="card border-secondary" style="background:#101713"><div class="table-responsive"><table class="table table-dark table-hover mb-0"><thead><tr><th>Paket</th><th>Siklus</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse($plans as $plan)<tr><td>{{ $plan->name }}</td><td>{{ ucfirst($plan->billing_cycle) }}</td><td>Rp{{ number_format($plan->price,0,',','.') }}</td><td>{{ $plan->is_active?'Aktif':'Nonaktif' }}</td><td><a class="btn btn-sm btn-outline-light" href="{{ route('admin.plans.edit',$plan) }}">Edit</a></td></tr>@empty<tr><td colspan="5" class="text-center text-secondary py-5">Belum ada paket.</td></tr>@endforelse
        </tbody></table></div></div>{{ $plans->links() }}
    </div>
</x-app-layout>
