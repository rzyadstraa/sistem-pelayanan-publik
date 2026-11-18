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
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Jika pengguna tidak login, arahkan ke halaman login
        if (!Auth::check()) {
            return redirect('login');
        }

        $user = Auth::user();

        // Periksa apakah peran pengguna ada di dalam daftar peran yang diizinkan
        if (in_array($user->role, $roles)) {
            return $next($request); // Lanjutkan jika diizinkan
        }

        // Jika peran tidak cocok, arahkan ke dasbor yang sesuai
        $redirectRoute = $user->role === 'ADMIN' ? 'admin.dashboard' : 'warga.dashboard';

        return redirect()->route($redirectRoute)->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
    }
}