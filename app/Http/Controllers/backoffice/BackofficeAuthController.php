<?php

namespace App\Http\Controllers\backoffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BackofficeAuthController extends Controller
{
    /**
     * Tampilkan form login internal staff
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $roleName = strtolower($user->role->name ?? '');
            if (in_array($roleName, ['admin', 'editor', 'author'], true)) {
                return redirect()->route('admin.dashboard');
            }
        }

        return view('backoffice.auth.login');
    }

    /**
     * Proses autentikasi login internal staff (Admin, Editor, Author)
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Nama pengguna atau alamat email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $fieldType = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        $remember = $request->boolean('remember');

        if (Auth::attempt([$fieldType => $credentials['login'], 'password' => $credentials['password']], $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $roleName = strtolower($user->role->name ?? '');

            // Pastikan hanya role internal yang bisa masuk lewat portal ini
            if (!in_array($roleName, ['admin', 'editor', 'author'], true)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'login' => 'Akses ditolak. Halaman masuk ini hanya diperuntukkan bagi staf internal BNN Kota Banjarmasin.',
                ])->onlyInput('login');
            }

            // Sesuai arahan: arahkan staf ke dashboard admin
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang, ' . $user->name . ' (' . ucfirst($roleName) . ')');
        }

        return back()->withErrors([
            'login' => 'Nama pengguna, alamat email, atau kata sandi tidak cocok.',
        ])->onlyInput('login');
    }

    /**
     * Logout dari sesi staff
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('masuk')->with('status', 'Anda telah berhasil keluar.');
    }
}
