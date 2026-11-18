<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Tetap satu field "username" (bisa username atau NIK) + password
    public function rules(): array
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Tentukan pasangan credential yang akan dicoba.
     * Logika: jika input hanya angka dan 16 digit -> pakai kolom 'nik', selain itu 'username'.
     * (Ubah aturan panjang sesuai kebutuhanmu.)
     */
    protected function credentials(): array
    {
        $login   = trim((string) $this->input('username'));
        $isNik   = ctype_digit($login) && strlen($login) === 16; // <- sesuaikan bila perlu
        $field   = $isNik ? 'nik' : 'username';

        return [
            $field     => $login,
            'password' => (string) $this->input('password'),
        ];
    }

    /**
     * Coba autentikasi dengan credentials() di atas.
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->credentials(), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'username' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'username' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Kunci throttle berdasarkan input username mentah + IP.
     */
    public function throttleKey(): string
    {
        $raw = (string) $this->input('username');

        // Gunakan transliterate agar aman untuk key, sama seperti bawaan Breeze.
        return Str::transliterate(Str::lower($raw).'|'.$this->ip());
    }
}
