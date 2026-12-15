<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    /**
     * Menampilkan daftar semua jadwal.
     */
    public function index()
    {
        $schedules = Schedule::with(['application.service', 'application.user.profile', 'petugas'])
            ->latest('tanggal_waktu')
            ->get();

        // Permohonan yang masih berjalan (menunggu verifikasi / diproses) dan belum punya jadwal
        $unscheduledApplications = Application::whereIn('status', Application::ACTIVE_STATUSES)
            ->whereDoesntHave('schedule')
            ->with(['user.profile', 'service'])
            ->get();

        return view('admin.schedules.index', compact('schedules', 'unscheduledApplications'));
    }

    /**
     * Menyimpan jadwal baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id|unique:schedules,application_id',
            'tanggal_waktu' => 'required|date|after:now',
            'metode' => 'required|string|in:WA,Chat',
        ], [
            'application_id.unique' => 'Permohonan ini sudah punya jadwal. Ubah jadwal yang ada bila perlu.',
            'tanggal_waktu.after'   => 'Waktu konsultasi harus di masa mendatang.',
        ]);

        // Konsultasi hanya untuk permohonan yang masih berjalan
        $application = Application::findOrFail($request->application_id);
        if (! in_array($application->status, Application::ACTIVE_STATUSES, true)) {
            return back()->with('error', 'Jadwal hanya bisa dibuat untuk permohonan yang masih menunggu verifikasi atau diproses.');
        }

        // Jadwal baru selalu berstatus TERJADWAL; SELESAI/DIBATALKAN diatur lewat edit
        Schedule::create([
            'application_id' => $application->id,
            'assigned_to'    => Auth::id(),
            'tanggal_waktu'  => $request->tanggal_waktu,
            'metode'         => $request->metode,
            'status'         => 'TERJADWAL',
        ]);

        return back()->with('success', 'Jadwal berhasil dibuat!');
    }

    /**
     * Update jadwal.
     */
    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'tanggal_waktu' => 'required|date',
            'status'        => 'required|string|in:TERJADWAL,SELESAI,DIBATALKAN',
        ]);

        $schedule->update([
            'tanggal_waktu' => $request->tanggal_waktu,
            'status'        => $request->status,
        ]);

        return back()->with('success', 'Jadwal berhasil diperbarui!');
    }

    /**
     * Hapus jadwal.
     */
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}
