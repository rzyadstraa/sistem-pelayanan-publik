<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $profile = $user->profile; // ambil relasi citizen_profile

        return view('warga.profile.edit', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $profile = $user->profile;

        $request->validate([
            // NIK dipakai untuk login (tabel users) dan data warga (citizen_profiles): harus unik di keduanya
            'nik' => [
                'required', 'digits:16',
                Rule::unique('users', 'nik')->ignore($user->id),
                Rule::unique('citizen_profiles', 'nik')->ignore($profile->id),
            ],
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_wa' => 'required|string|max:20',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        if ($request->filled('new_password') && ! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah']);
        }

        DB::transaction(function () use ($request, $user, $profile) {
            // Update akun user (NIK ikut diperbarui agar login dengan NIK baru tetap berfungsi)
            $user->username = $request->username;
            $user->nik = $request->nik;
            if ($request->filled('new_password')) {
                $user->password = Hash::make($request->new_password);
            }
            $user->save();

            // Update profil warga
            $profile->update([
                'nik' => $request->nik,
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'no_wa' => $request->no_wa,
            ]);
        });

        return redirect()->route('warga.profile')->with('success', 'Profil berhasil diperbarui!');
    }
}
