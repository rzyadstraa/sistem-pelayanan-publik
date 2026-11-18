<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'assigned_to',
        'tanggal_waktu',
        'metode',
        'status',
    ];

    /**
     * Mendapatkan permohonan yang terkait dengan jadwal ini.
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Mendapatkan admin (petugas) yang ditugaskan.
     */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}