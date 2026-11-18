<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'status',
        'tanggal',
    ];

    protected $dates = [
    'tanggal_mulai',
    'tanggal_selesai',
    ];


    /**
     * Mendapatkan user yang membuat permohonan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mendapatkan layanan yang terkait dengan permohonan.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Mendapatkan semua dokumen pendukung untuk permohonan ini.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    /**
     * Mendapatkan semua riwayat status untuk permohonan ini.
     */
    public function statusHistory(): HasMany
    {
        return $this->hasMany(\App\Models\StatusHistory::class);
    }

    /**
     * Mendapatkan jadwal yang terkait dengan permohonan ini.
     */
    public function schedule(): HasOne
    {
        return $this->hasOne(Schedule::class);
    }

    /**
     * Mendapatkan ulasan untuk permohonan ini.
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
    
    /**
     * Mendapatkan dokumen hasil untuk permohonan ini.
     */
    public function outputDocuments(): HasMany
    {
        return $this->hasMany(OutputDocument::class);
    }
}