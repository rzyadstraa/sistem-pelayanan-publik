<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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
            ->with(['user.profile', 'service'])
            ->addSelect([
                'first_processed_at' => DB::table('status_history') // ✅ pakai singular
                    ->selectRaw('MIN(tanggal)')
                    ->whereColumn('status_history.application_id', 'applications.id')
                    ->where('to_status', 'DIPROSES')
            ])
            ->oldest('tanggal')
            ->get()
            ->map(function ($app) {
                $startAt = $app->first_processed_at ?? $app->tanggal;

                $mulai = Carbon::parse($startAt)->startOfDay();
                $today = now()->startOfDay();
                $hariBerlalu = max(0, $mulai->diffInDays($today, false));

                $slaLimit = (int) ($app->service->sla_hari ?? 0);
                $terlambat = $hariBerlalu > $slaLimit;

                $app->hari_berlalu = $hariBerlalu;
                $app->sla_limit = $slaLimit;
                $app->sla_status = $terlambat ? 'Terlambat' : 'Tepat Waktu';
                $app->sla_color = $terlambat ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800';

                return $app;
            });

        return view('admin.applications.processing', compact('applications'));
    }

    public function approve(Application $application)
    {
        $application->update(['status' => 'DIPROSES']);

        $application->statusHistory()->create([
            'from_status' => 'MENUNGGU_VERIFIKASI',
            'to_status'   => 'DIPROSES',
            'catatan'     => 'Permohonan disetujui dan mulai diproses',
            'changed_by'  => Auth::id(),
            'tanggal'     => now(),
        ]);

        return back()->with('success', 'Permohonan berhasil disetujui.');
    }

    public function reject(Request $request, Application $application)
    {
        $request->validate(['reason' => 'required|string|min:10']);

        $application->update(['status' => 'DITOLAK']);

        $application->statusHistory()->create([
            'from_status' => 'MENUNGGU_VERIFIKASI',
            'to_status'   => 'DITOLAK',
            'catatan'     => 'Permohonan ditolak. Alasan: ' . $request->reason,
            'changed_by'  => Auth::id(),
            'tanggal'     => now(),
        ]);

        return back()->with('success', 'Permohonan telah ditolak.');
    }

    public function complete(Application $application)
    {
        $application->update(['status' => 'SELESAI']);

        $application->statusHistory()->create([
            'from_status' => 'DIPROSES',
            'to_status'   => 'SELESAI',
            'catatan'     => 'Permohonan selesai diproses',
            'changed_by'  => Auth::id(),
            'tanggal'     => now(),
        ]);

        return back()->with('success', 'Proses permohonan berhasil diselesaikan.');
    }
}
