<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use App\Support\DocumentStorage;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'status',
        'tanggal',
    ];

    /** Status yang masih berjalan (jadwal konsultasi masih relevan). */
    public const ACTIVE_STATUSES = ['MENUNGGU_VERIFIKASI', 'DIPROSES'];

    // ------------------------------------------------------------------
    // SLA: dihitung dalam HARI KERJA (Senin–Jumat) sejak permohonan
    // disetujui (status DIPROSES). Satu sumber untuk tabel & modal admin.
    // ------------------------------------------------------------------

    /** Kapan hitungan SLA dimulai: saat disetujui, atau tanggal pengajuan bila belum ada riwayat. */
    public function slaStartedAt(): Carbon
    {
        $history = $this->relationLoaded('statusHistory') ? $this->statusHistory : $this->statusHistory()->get();
        $approvedAt = $history->where('to_status', 'DIPROSES')->min('tanggal');

        return Carbon::parse($approvedAt ?? $this->tanggal);
    }

    /** @return array{mulai: string, hari_berlalu: int, batas: int, terlambat: bool} */
    public function slaSummary(): array
    {
        $start = $this->slaStartedAt()->startOfDay();
        $today = now()->startOfDay();

        $elapsed = $start->lt($today) ? (int) $start->diffInWeekdays($today) : 0;
        $limit   = (int) ($this->service->sla_hari ?? 0);

        return [
            'mulai'        => $start->toDateString(),
            'hari_berlalu' => $elapsed,
            'batas'        => $limit,
            'terlambat'    => $elapsed > $limit,
        ];
    }

    // ------------------------------------------------------------------
    // Notifikasi WhatsApp untuk warga (dibuka petugas lewat wa.me)
    // ------------------------------------------------------------------

    /** Tautan wa.me berisi pesan sesuai status saat ini, atau null bila nomor WA kosong. */
    public function citizenWhatsappUrl(?string $alasan = null): ?string
    {
        $nomor = preg_replace('/\D/', '', (string) $this->user?->profile?->no_wa);
        if ($nomor === '') {
            return null;
        }
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        $nama    = $this->user?->profile?->nama ?? 'Bapak/Ibu';
        $layanan = $this->service?->nama ?? 'layanan';
        $link    = route('login');

        $pesan = match ($this->status) {
            'DIPROSES' => "Halo {$nama}, permohonan {$layanan} Anda di Kecamatan Gebog sudah diverifikasi dan sedang diproses. "
                        . "Perkiraan selesai {$this->service?->sla_hari} hari kerja. Pantau statusnya di GEBOG SIPP: {$link}",
            'DITOLAK'  => "Halo {$nama}, mohon maaf, permohonan {$layanan} Anda belum dapat kami proses. "
                        . ($alasan ? "Alasan: {$alasan} " : '')
                        . "Silakan perbaiki lalu ajukan ulang melalui GEBOG SIPP: {$link}",
            'SELESAI'  => "Halo {$nama}, permohonan {$layanan} Anda sudah selesai. "
                        . "Dokumen hasil bisa diunduh di menu Download GEBOG SIPP: {$link}",
            default    => "Halo {$nama}, ada pembaruan untuk permohonan {$layanan} Anda. Cek di GEBOG SIPP: {$link}",
        };

        return 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan);
    }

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

    /**
     * Simpan file hasil layanan (di disk privat) dan catat sebagai dokumen hasil.
     */
    public function attachOutputDocument(UploadedFile $file, string $nomorSurat): OutputDocument
    {
        return $this->outputDocuments()->create([
            'nomor_surat'    => $nomorSurat,
            'file_path'      => $file->store('outputs/' . $this->id, DocumentStorage::DISK),
            'tanggal_upload' => now(),
        ]);
    }
}