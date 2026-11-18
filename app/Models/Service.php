<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'sla_hari',
    ];

    /**
     * Mendapatkan semua permohonan untuk layanan ini.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}