<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'nik',        // ← tambahkan ini supaya bisa disimpan & diupdate
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke profil warga (jika ada).
     */
    public function profile(): HasOne
    {
        return $this->hasOne(\App\Models\CitizenProfile::class);
    }

    /**
     * Relasi ke tabel permohonan (applications).
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Relasi ke ulasan (reviews) yang dibuat user.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
