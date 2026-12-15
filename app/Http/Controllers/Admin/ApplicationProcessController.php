<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApplicationProcessController extends Controller
{
    public function incoming()
    {
        $applications = Application::where('status', 'MENUNGGU_VERIFIKASI')
            ->with(['user.profile', 'service'])
            ->latest('tanggal')
            ->get();

        return view('admin.applications.incoming', compact('applications'));
    }

    public function processing()
    {
        $applications = Application::where('status', 'DIPROSES')
            ->with(['user.profile', 'service', 'statusHistory'])
            ->oldest('tanggal')
            ->get()
            ->each(function (Application $app) {
                // Satu perhitungan SLA (hari kerja sejak disetujui) untuk tabel & modal
                $app->setAttribute('sla', $app->slaSummary());
                $app->unsetRelation('statusHistory');
            });

        return view('admin.applications.processing', compact('applications'));
    }

    public function approve(Application $application)
    {
        $ok = $this->changeStatus($application, 'MENUNGGU_VERIFIKASI', 'DIPROSES', 'Permohonan disetujui dan mulai diproses');

        return $ok
            ? $this->done($application, 'Permohonan berhasil disetujui dan mulai diproses.')
            : $this->invalidTransition($application, 'disetujui');
    }

    public function reject(Request $request, Application $application)
    {
        $request->validate(['reason' => 'required|string|min:10']);

        $ok = $this->changeStatus($application, 'MENUNGGU_VERIFIKASI', 'DITOLAK', 'Permohonan ditolak. Alasan: ' . $request->reason);

        return $ok
            ? $this->done($application, 'Permohonan telah ditolak.', $request->reason)
            : $this->invalidTransition($application, 'ditolak');
    }

    /**
     * Menyelesaikan permohonan. Dokumen hasil wajib diunggah sekaligus,
     * agar warga tidak melihat status SELESAI tanpa dokumen yang bisa diunduh.
     */
    public function complete(Request $request, Application $application)
    {
        $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'file'        => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'file.required' => 'Dokumen hasil layanan wajib diunggah sebelum permohonan diselesaikan.',
        ]);

        $ok = $this->changeStatus(
            $application,
            'DIPROSES',
            'SELESAI',
            'Permohonan selesai. Dokumen hasil diunggah: ' . $request->nomor_surat,
            fn (Application $locked) => $locked->attachOutputDocument($request->file('file'), $request->nomor_surat),
        );

        return $ok
            ? $this->done($application, 'Permohonan selesai dan dokumen hasil sudah tersedia untuk warga.')
            : $this->invalidTransition($application, 'diselesaikan');
    }

    /** Pesan sukses + tautan WhatsApp agar petugas bisa langsung mengabari warga. */
    private function done(Application $application, string $message, ?string $alasan = null)
    {
        $application->refresh()->load('user.profile', 'service');

        return back()
            ->with('success', $message)
            ->with('wa_notify', $application->citizenWhatsappUrl($alasan));
    }

    /**
     * Ubah status hanya jika status saat ini sama dengan $from.
     * Baris dikunci selama transaksi agar dua klik bersamaan tidak sama-sama lolos.
     */
    private function changeStatus(Application $application, string $from, string $to, string $catatan, ?\Closure $beforeUpdate = null): bool
    {
        return DB::transaction(function () use ($application, $from, $to, $catatan, $beforeUpdate) {
            $locked = Application::whereKey($application->id)->lockForUpdate()->first();

            if (! $locked || $locked->status !== $from) {
                return false;
            }

            if ($beforeUpdate) {
                $beforeUpdate($locked);
            }

            $locked->update(['status' => $to]);

            $locked->statusHistory()->create([
                'from_status' => $from,
                'to_status'   => $to,
                'catatan'     => $catatan,
                'changed_by'  => Auth::id(),
                'tanggal'     => now(),
            ]);

            // Permohonan sudah tidak berjalan: batalkan jadwal konsultasi yang belum terlaksana
            if (! in_array($to, Application::ACTIVE_STATUSES, true)) {
                $locked->schedule()
                    ->where('status', 'TERJADWAL')
                    ->where('tanggal_waktu', '>', now())
                    ->update(['status' => 'DIBATALKAN']);
            }

            return true;
        });
    }

    private function invalidTransition(Application $application, string $aksi)
    {
        $status = str_replace('_', ' ', $application->fresh()->status ?? '-');

        return back()->with('error', "Permohonan tidak bisa {$aksi} karena statusnya sekarang {$status}.");
    }
}
