<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'nama_dokumen',
        'file_path',
    ];

    /** URL aman (lewat pengecekan login & pemilik) untuk membuka file. */
    protected $appends = ['url'];

    public function getUrlAttribute(): string
    {
        return route('files.application', $this);
    }

    /**
     * Mendapatkan permohonan yang memiliki dokumen ini.
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}