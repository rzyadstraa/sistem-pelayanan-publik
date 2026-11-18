<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\StatusHistory;
use Carbon\Carbon;

class StaffProfileController extends Controller
{
    /**
     * GET /admin/profile
     * Tampilkan profil petugas + statistik.
     */
    public function index()
    {
        $user = Auth::user();

        // Aktivitas terbaru (maks 10)
        $recentActivities = StatusHistory::with(['application.service', 'application.user.profile'])
            ->where('changed_by', $user->id)
            ->latest('tanggal')
            ->limit(10)
            ->get();

        // Total permohonan yang diselesaikan oleh petugas ini
        $totalProcessed = StatusHistory::where('changed_by', $user->id)
            ->where('to_status', 'SELESAI')
            ->count();

        // Diselesaikan bulan ini oleh petugas ini
        $completedThisMonth = StatusHistory::where('changed_by', $user->id)
            ->where('to_status', 'SELESAI')
            ->whereBetween('tanggal', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();

        /**
         * Rata-rata waktu proses (hari) untuk aplikasi yang SELESAI oleh petugas ini.
         * - Ambil semua application_id yang SELESAI oleh petugas ini
         * - Untuk masing-masing aplikasi, cari:
         *   - waktu mulai = pertama kali to_status == 'DIPROSES'
         *   - waktu selesai = pertama kali to_status == 'SELESAI'
         * - Durasi = max(0, selisih jam / 24)
         */
        $doneAppIds = StatusHistory::where('changed_by', $user->id)
            ->where('to_status', 'SELESAI')
            ->pluck('application_id')
            ->unique()
            ->values();

        $histories = StatusHistory::whereIn('application_id', $doneAppIds)
            ->orderBy('application_id')
            ->orderBy('tanggal')
            ->get()
            ->groupBy('application_id');

        $totalDays = 0.0;
        $count = 0;

        foreach ($histories as $appId => $records) {
            $start = $records->first(fn ($h) => $h->to_status === 'DIPROSES');
            $finish = $records->first(fn ($h) => $h->to_status === 'SELESAI');

            if ($start && $finish) {
                $tStart = Carbon::parse($start->tanggal);
                $tFinish = Carbon::parse($finish->tanggal);
                if ($tFinish->lessThan($tStart)) {
                    // data jelek, lewati
                    continue;
                }
                $hours = $tStart->diffInHours($tFinish);
                $totalDays += ($hours / 24);
                $count++;
            }
        }

        $avgProcessingTime = $count > 0 ? round($totalDays / $count, 1) : 0;

        $stats = [
            'totalProcessed'     => $totalProcessed,
            'completedThisMonth' => $completedThisMonth,
            'avgProcessingTime'  => $avgProcessingTime,
        ];

        return view('admin.profile.index', compact('user', 'stats', 'recentActivities'));
    }

    /**
     * POST /admin/profile
     * Update username + (opsional) password.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'username'          => 'required|string|max:255|unique:users,username,' . $user->id,
            'current_password'  => 'nullable|string',
            'new_password'      => 'nullable|string|min:6|confirmed', // butuh field new_password_confirmation
        ]);

        // Update username
        $user->username = $request->username;

        // Jika user mengisi password baru
        if ($request->filled('new_password')) {
            // Pastikan current_password benar
            if (! $request->filled('current_password') || ! Hash::check($request->current_password, $user->password)) {
                return back()
                    ->withErrors(['current_password' => 'Password saat ini salah'])
                    ->withInput();
            }

            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
