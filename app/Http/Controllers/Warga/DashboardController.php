<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'totalPermohonan' => $user->applications()->count(),
            'menungguVerifikasi' => $user->applications()->where('status', 'MENUNGGU_VERIFIKASI')->count(),
            'diproses' => $user->applications()->where('status', 'DIPROSES')->count(),
            'selesai' => $user->applications()->where('status', 'SELESAI')->count(),
        ];

        $recentApplications = $user->applications()->with('service')
            ->latest('tanggal')
            ->take(5)
            ->get();

        return view('warga.dashboard', compact('stats', 'recentApplications'));
    }
}