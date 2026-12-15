<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::with('role')
            ->when($request->filled('role'), fn ($q) => $q->whereHas('role', fn ($r) => $r->where('name', $request->string('role'))))
            ->when($request->filled('search'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->string('search') . '%')
                  ->orWhere('username', 'like', '%' . $request->string('search') . '%')
                  ->orWhere('email', 'like', '%' . $request->string('search') . '%');
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();
        return view('admin.users.index', [
            'users' => $users,
            'totalUsers' => User::count(),
            'roleCounts' => Role::withCount('users')->get()->keyBy('name'),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role_id' => ['required', 'integer', Rule::exists('roles', 'id')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $data['password'] = Hash::make($data['password']);

        $user = User::create([
            ...collect($data)->except('password')->all(),
            'password' => $data['password'],
        ]);
        $user->sendEmailVerificationNotification();

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna dibuat. Link verifikasi email telah dikirim.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'role_id' => ['required', 'integer', Rule::exists('roles', 'id')],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($user->id === $request->user()->id && (int) $data['role_id'] !== (int) $user->role_id) {
            return back()->withInput()->with('error', 'Peran akun admin yang sedang digunakan tidak dapat diubah.');
        }

        $emailChanged = $user->email !== $data['email'];
        $user->fill(collect($data)->except('password')->all());
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        if ($emailChanged) {
            $user->email_verified_at = null;
        }
        $user->save();

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
            if ($user->is($request->user())) {
                return redirect()->route('verification.notice')
                    ->with('status', 'verification-link-sent');
            }
        }

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
