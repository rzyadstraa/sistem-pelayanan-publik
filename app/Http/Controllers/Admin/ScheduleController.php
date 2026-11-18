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

        // Permohonan DIPROSES yang belum punya jadwal
        $unscheduledApplications = Application::where('status', 'DIPROSES')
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
            'tanggal_waktu' => 'required|date',
            'metode' => 'required|string|in:WA,Chat',
            'status' => 'required|string|in:TERJADWAL,SELESAI,DIBATALKAN',
        ]);

        Schedule::create([
            'application_id' => $request->application_id,
            'assigned_to'    => Auth::id(),
            'tanggal_waktu'  => $request->tanggal_waktu,
            'metode'         => $request->metode,
            'status'         => $request->status,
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
