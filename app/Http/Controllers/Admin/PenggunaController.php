<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    private const ROLES = [
        'warehouse_staff' => 'Staff Gudang',
        'cashier' => 'Kasir',
    ];

    // tampilkan daftar user
    public function index(): View
    {
        $users = User::where('peran', '!=', 'super_admin')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboards.Pengguna.Pengguna', [
            'users' => $users,
            'roles' => self::ROLES,
        ]);
    }

    // form tambah user
    public function create(): View
    {
        return view('dashboards.Pengguna.PenggunaTambah', [
            'roles' => self::ROLES,
        ]);
    }

    // simpan user baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

        User::create([
            'nama' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'peran' => $validated['role'],
            'no_telepon' => $validated['phone'] ?? null,
            'aktif' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan.');
    }

    // form edit user
    public function edit(User $user): View|RedirectResponse
    {
        if ($user->peran === 'super_admin') {
            return back()->with('error', 'Akun Super Admin tidak dapat diubah melalui menu ini.');
        }

        return view('dashboards.Pengguna.PenggunaEdit', [
            'user' => $user,
            'roles' => self::ROLES,
        ]);
    }

    // perbarui data user
    public function update(Request $request, User $user): RedirectResponse
    {
        if ($user->peran === 'super_admin') {
            return back()->with('error', 'Akun Super Admin tidak dapat diubah melalui menu ini.');
        }

        $validated = $this->validateUser($request, $user);

        $user->nama = $validated['name'];
        $user->username = $validated['username'];
        $user->email = $validated['email'];
        $user->no_telepon = $validated['phone'] ?? null;
        $user->peran = $validated['role'];
        $user->aktif = $request->boolean('is_active');

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()->route('admin.users')->with('success', 'Data user berhasil diperbarui.');
    }

    // hapus user
    public function destroy(User $user): RedirectResponse
    {
        if ($user->peran === 'super_admin') {
            return back()->with('error', 'Akun Super Admin tidak dapat dihapus.');
        }

        $userName = $user->nama;
        $user->delete();

        return redirect()->route('admin.users')->with('success', "User {$userName} berhasil dihapus.");
    }

    // hapus banyak user sekaligus (kecuali super_admin)
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string'],
        ])['ids'];

        $count = User::whereIn('id', $ids)->where('peran', '!=', 'super_admin')->delete();

        return redirect()->route('admin.users')->with('success', "{$count} user berhasil dihapus.");
    }

    // validasi input user
    private function validateUser(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('pengguna', 'username')->ignore($user?->id)],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('pengguna', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:6'],
            'role' => ['required', 'in:warehouse_staff,cashier'],
            'phone' => ['nullable', 'string', 'max:20'],
            'is_active' => ['required', 'in:0,1'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, strip (-), dan garis bawah (_).',
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Pilihan role hanya Staff Gudang atau Kasir.',
            'is_active.required' => 'Status akun wajib dipilih.',
            'is_active.in' => 'Pilihan status akun tidak valid.',
        ]);
    }
}
