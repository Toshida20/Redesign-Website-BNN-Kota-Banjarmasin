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
            return redirect()->route('masuk')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $user = Auth::user();
        $userRole = $user->role ? strtolower($user->role->name) : null;

        if (empty($roles)) {
            return $next($request);
        }

        $allowedRoles = array_map('strtolower', $roles);

        if ($userRole && in_array($userRole, $allowedRoles, true)) {
            return $next($request);
        }

        abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}
