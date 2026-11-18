<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusHistory extends Model
{
    use HasFactory;

    // Karena tabelnya bernama "status_history" (singular)
    protected $table = 'status_history';

    protected $fillable = [
        'application_id',
        'changed_by',
        'from_status',
        'to_status',
        'catatan',
        'tanggal',
    ];

    // Relasi ke Application
    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    // Relasi ke User (petugas)
    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
