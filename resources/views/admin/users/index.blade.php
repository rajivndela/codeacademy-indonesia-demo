<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <p class="small text-success fw-semibold text-uppercase mb-1">Akses platform</p>
                <h2 class="h4 mb-0 text-white">Manajemen pengguna</h2>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-success"><i class="bi bi-person-plus me-1"></i>Tambah pengguna</a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card h-100 text-white" style="background:#101713"><div class="card-body"><small class="text-secondary">Semua pengguna</small><h3 class="h3 text-success mb-0">{{ $totalUsers }}</h3></div></div>
            </div>
            @foreach($roleCounts as $roleName => $role)
                <div class="col-sm-6 col-xl-3">
                    <div class="card h-100 text-white" style="background:#101713"><div class="card-body"><small class="text-secondary">{{ ucfirst($roleName) }}</small><h3 class="h3 text-success mb-0">{{ $role->users_count }}</h3></div></div>
                </div>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="card p-3 mb-3" style="background:#101713">
            <div class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label class="form-label" for="user-search">Cari pengguna</label>
                    <input id="user-search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nama, username, atau email">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="user-role">Peran</label>
                    <select id="user-role" name="role" class="form-select">
                        <option value="">Semua peran</option>
                        @foreach($roleCounts as $roleName => $role)
                            <option value="{{ $roleName }}" @selected(request('role') === $roleName)>{{ ucfirst($roleName) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-success flex-grow-1" type="submit">Filter</button>
                    @if(request()->hasAny(['search', 'role']))<a href="{{ route('admin.users.index') }}" class="btn btn-outline-light" aria-label="Hapus filter"><i class="bi bi-x-lg"></i></a>@endif
                </div>
            </div>
        </form>

        <div class="card text-white" style="background:#101713">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead><tr><th>Pengguna</th><th>Email</th><th>Peran</th><th>Verifikasi</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td><strong>{{ $user->name }}</strong><small class="d-block text-secondary">{{ $user->username ?: 'Tanpa username' }}</small></td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge rounded-pill border border-secondary text-light">{{ ucfirst($user->role?->name ?? 'Tanpa peran') }}</span></td>
                                <td><span class="badge {{ $user->email_verified_at ? 'text-bg-success' : 'text-bg-warning' }}">{{ $user->email_verified_at ? 'Terverifikasi' : 'Belum diverifikasi' }}</span></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-light" href="{{ route('admin.users.edit', $user) }}"><i class="bi bi-pencil me-1"></i>Edit</a>
                                    @if($user->id !== auth()->id())
                                        <form class="d-inline" method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash me-1"></i>Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><div class="empty-state m-3"><i class="bi bi-people fs-2 text-success"></i><p class="text-secondary mt-2 mb-0">Tidak ada pengguna yang cocok.</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $users->links() }}</div>
    </div>
</x-app-layout>
