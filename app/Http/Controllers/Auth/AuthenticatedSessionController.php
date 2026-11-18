<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Baris ini sudah benar, mencoba login dengan username
        $request->authenticate();

        $request->session()->regenerate();

        // === TAMBAHKAN ATAU GANTI LOGIKA DI BAWAH INI ===
        $user = $request->user();

        if ($user->role === 'ADMIN') {
            // Jika admin, arahkan ke rute 'admin.dashboard'
            return redirect()->intended(route('admin.dashboard'));
        }

        // Jika bukan admin (berarti warga), arahkan ke rute 'warga.dashboard'
        return redirect()->intended(route('warga.dashboard'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
