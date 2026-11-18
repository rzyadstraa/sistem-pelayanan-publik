<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalPermohonan' => Application::count(),
            'menungguVerifikasi' => Application::where('status', 'MENUNGGU_VERIFIKASI')->count(),
            'diproses' => Application::where('status', 'DIPROSES')->count(),
            'selesai' => Application::where('status', 'SELESAI')->count(),
            'ditolak' => Application::where('status', 'DITOLAK')->count(),
        ];

        $recentApplications = Application::with(['user.profile', 'service'])
            ->latest('tanggal')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentApplications'));
    }
}