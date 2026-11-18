<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $applicationIds = $user->applications()->pluck('id');

        $schedules = Schedule::whereIn('application_id', $applicationIds)
            ->with(['application.service', 'petugas'])
            ->latest('tanggal_waktu')
            ->get();

        return view('warga.schedules.index', compact('schedules'));
    }
}