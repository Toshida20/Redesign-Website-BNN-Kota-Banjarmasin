<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManageController extends Controller
{
    /**
     * Tampilkan halaman kelola akun petugas
     */
    public function index(Request $request)
    {
        return redirect()->route('admin.dashboard', $request->query());
    }

    /**
     * Form pembuatan akun petugas
     */
    public function create()
    {
        $roles = Role::whereIn('name', ['admin', 'editor', 'author'])->get();
        return view('admin.users.create-account', compact('roles'));
    }

    /**
     * Simpan akun petugas baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role'                  => ['required', 'string', Rule::in(['admin', 'editor', 'author'])],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'         => 'Nama petugas wajib diisi.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.unique'          => 'Alamat email sudah terdaftar.',
            'role.required'         => 'Pilihan peran/role wajib ditentukan.',
            'role.in'               => 'Role yang dipilih harus Admin, Editor, atau Author.',
            'password.required'     => 'Kata sandi wajib diisi.',
            'password.min'          => 'Kata sandi minimal berjumlah 8 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $role = Role::firstOrCreate(['name' => strtolower($validated['role'])]);

        User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'role_id'           => $role->id,
            'password'          => Hash::make($validated['password']),
            'is_active'         => true,
            'email_verified_at' => now(),
            'created_at'        => now(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Akun petugas "' . $validated['name'] . '" berhasil dibuat.');
    }

    /**
     * Form edit akun petugas
     */
    public function edit(string $id)
    {
        $user = User::with('role')->findOrFail($id);

        // Dashboard admin hanya KHUSUS untuk akun petugas/staf (Admin, Editor, Author)
        // Dilarang melakukan CRUD pada akun user publik
        if (!$user->isStaff()) {
            return redirect()->route('admin.dashboard')->withErrors([
                'user_error' => 'Aksi tidak diizinkan. Pengelolaan akun pengguna publik tidak dapat dilakukan melalui dashboard admin.',
            ]);
        }

        $roles = Role::whereIn('name', ['admin', 'editor', 'author'])->get();
        return view('admin.users.edit-role', compact('user', 'roles'));
    }

    /**
     * Detail akun (dialihkan ke dashboard admin)
     */
    public function show(string $id)
    {
        return redirect()->route('admin.dashboard');
    }

    /**
     * Perbarui data akun petugas
     */
    public function update(Request $request, string $id)
    {
        $user = User::with('role')->findOrFail($id);

        // Dashboard admin hanya KHUSUS untuk akun petugas/staf (Admin, Editor, Author)
        // Dilarang melakukan CRUD pada akun user publik
        if (!$user->isStaff()) {
            return redirect()->route('admin.dashboard')->withErrors([
                'user_error' => 'Aksi tidak diizinkan. Pengelolaan akun pengguna publik tidak dapat dilakukan melalui dashboard admin.',
            ]);
        }

        $validated = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'                  => ['required', 'string', Rule::in(['admin', 'editor', 'author'])],
            'password'              => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'         => 'Nama petugas wajib diisi.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.unique'          => 'Alamat email sudah digunakan oleh akun lain.',
            'role.required'         => 'Pilihan peran/role wajib ditentukan.',
            'password.min'          => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $role = Role::firstOrCreate(['name' => strtolower($validated['role'])]);

        $userData = [
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'role_id' => $role->id,
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $user->update($userData);

        return redirect()->route('admin.dashboard')->with('success', 'Data akun petugas "' . $user->name . '" berhasil diperbarui.');
    }

    /**
     * Hapus akun petugas
     */
    public function destroy(string $id)
    {
        $user = User::with('role')->findOrFail($id);

        // Dashboard admin hanya KHUSUS untuk akun petugas/staf (Admin, Editor, Author)
        // Dilarang melakukan CRUD pada akun user publik
        if (!$user->isStaff()) {
            return redirect()->route('admin.dashboard')->withErrors([
                'delete_error' => 'Aksi tidak diizinkan. Akun pengguna publik tidak dapat dihapus melalui dashboard admin.',
            ]);
        }

        // Jangan izinkan admin menghapus dirinya sendiri yang sedang login
        if (Auth::id() === $user->id) {
            return redirect()->route('admin.dashboard')->withErrors([
                'delete_error' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.',
            ]);
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Akun petugas "' . $userName . '" berhasil dihapus.');
    }
}
