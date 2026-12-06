<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            if ($request->is('admin') || $request->is('admin/*')) {
                return response()->view('errors.404', [], 404);
            }

            return redirect()->route('masuk')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $user = Auth::user();

        // 1. Validasi Status Akun (Aktif / Nonaktif)
        if (isset($user->is_active) && !$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            abort(403, 'Akses akun Anda telah dinonaktifkan. Hubungi Administrator untuk informasi lebih lanjut.');
        }

        if (empty($roles)) {
            return $next($request);
        }

        $userRole = $user->role ? strtolower($user->role->name) : null;
        $allowedRoles = array_map('strtolower', $roles);

        if ($userRole && in_array($userRole, $allowedRoles, true)) {
            return $next($request);
        }

        // 2. Arahkan staf yang membuka area di luar kewenangannya langsung ke dashboard masing-masing
        if ($userRole === 'admin') {
            return redirect()->route('author.dashboard');
        }

        if ($userRole === 'super_admin') {
            return redirect()->route('admin.dashboard');
        }

        // 3. Validasi Akun Publik yang Mencoba Masuk ke Area Staf Internal
        if (method_exists($user, 'isStaff') && !$user->isStaff()) {
            abort(403, 'Maaf, halaman yang Anda minta tidak dapat diakses.');
        }

        // 3. Validasi Hak Akses Antar Peran Staf (Super Admin, Admin)
        $roleLabels = [
            'super_admin' => 'Super Admin',
            'admin'       => 'Admin',
        ];

        $requiredRolesList = array_map(fn($r) => $roleLabels[strtolower($r)] ?? ucfirst($r), $roles);
        $requiredText = implode(' atau ', $requiredRolesList);
        $userText = $roleLabels[$userRole] ?? ucfirst($userRole ?? 'Staf');

        abort(403, "Akses Ditolak. Anda tidak memiliki hak akses untuk membuka halaman ini.");
    }
}
