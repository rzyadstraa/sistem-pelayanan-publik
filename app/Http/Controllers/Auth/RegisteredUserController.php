<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            // Lebih tepat pakai digits:16 agar benar-benar 16 angka
            'nik'      => ['required', 'digits:16', 'unique:users,nik', 'unique:citizen_profiles,nik'],
            'nama'     => ['required', 'string', 'max:255'],
            'no_wa'    => ['required', 'string', 'max:15'],
            'alamat'   => ['required', 'string'],
            'username' => ['required', 'string', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'username' => $request->username,
            'nik'      => $request->nik,              // ← WAJIB: simpan juga ke tabel users
            'password' => Hash::make($request->password),
            'role'     => 'WARGA',
        ]);

        // Jika kamu tetap ingin menyimpan NIK juga di profile, tidak masalah (redundan tapi ok)
        $user->profile()->create([
            'nik'    => $request->nik,
            'nama'   => $request->nama,
            'no_wa'  => $request->no_wa,
            'alamat' => $request->alamat,
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect(route('warga.dashboard'));

    }
}
