<?php

namespace App\Http\Controllers\backoffice;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Password;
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
            if ($roleName === 'super_admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($roleName === 'admin') {
                return redirect()->route('author.dashboard');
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

        $user = User::whereRaw('LOWER(' . $fieldType . ') = ?', [strtolower($credentials['login'])])->first();

        if ($user && Password::check($credentials['password'], $user->password)) {
            Auth::login($user, $remember);
            $request->session()->regenerate();

            $roleName = strtolower($user->role->name ?? '');

            // Pastikan hanya role internal yang bisa masuk lewat portal ini
            if (!in_array($roleName, ['super_admin', 'admin'], true)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'login' => 'Akses ditolak. Halaman masuk ini hanya diperuntukkan bagi staf internal BNN Kota Banjarmasin.',
                ])->onlyInput('login');
            }

            // Arahkan ke dashboard masing-masing sesuai hak akses role
            $intended = session()->get('url.intended');

            if ($roleName === 'admin') {
                if ($intended && (str_contains($intended, '/admin') || (!str_contains($intended, '/author') && !str_contains($intended, '/editor')))) {
                    session()->forget('url.intended');
                }
                return redirect()->intended(route('author.dashboard'))
                    ->with('success', 'Selamat datang, ' . $user->name . ' (Admin)');
            } else {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang, ' . $user->name . ' (Super Admin)');
            }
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
        if (Auth::check()) {
            \App\Models\ContentNotificationRead::markAllAsSeen(Auth::user());
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('masuk')->with('status', 'Anda telah berhasil keluar.');
    }
}
