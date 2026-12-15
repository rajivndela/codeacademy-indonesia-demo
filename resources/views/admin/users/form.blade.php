<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="small text-success fw-semibold text-uppercase mb-1">Pengaturan akun dan akses</p>
            <h2 class="h4 mb-0 text-white">{{ isset($user) ? 'Edit pengguna' : 'Tambah pengguna' }}</h2>
        </div>
    </x-slot>

    <div class="container py-4">
        <div class="card text-white" style="background:#101713;max-width:820px">
            <div class="card-body p-4">
                <form method="POST" action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}">
                    @csrf
                    @if(isset($user)) @method('PUT') @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Nama lengkap</label>
                            <input id="name" name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" autocomplete="name" required>
                            @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="username">Nama pengguna</label>
                            <input id="username" name="username" class="form-control" value="{{ old('username', $user->username ?? '') }}" autocomplete="username" required>
                            @error('username')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" autocomplete="email" required>
                            @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">Nomor telepon <span class="text-secondary fw-normal">(opsional)</span></label>
                            <input id="phone" name="phone" type="tel" class="form-control" value="{{ old('phone', $user->phone ?? '') }}" autocomplete="tel">
                            @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="role_id">Peran</label>
                            <select id="role_id" name="role_id" class="form-select" required>
                                <option value="">Pilih peran</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id ?? '') == $role->id)>
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12"><hr class="border-secondary"><p class="small text-secondary mb-0">{{ isset($user) ? 'Kosongkan password jika tidak ingin menggantinya.' : 'Gunakan password sementara yang kuat dan bagikan melalui saluran aman.' }}</p></div>
                        <div class="col-md-6">
                            <label class="form-label" for="password">{{ isset($user) ? 'Password baru' : 'Password' }}</label>
                            <input id="password" name="password" type="password" class="form-control" autocomplete="new-password" @if(!isset($user)) required @endif>
                            @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Konfirmasi password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" @if(!isset($user)) required @endif>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button class="btn btn-success" type="submit"><i class="bi bi-check2 me-1"></i>Simpan pengguna</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
