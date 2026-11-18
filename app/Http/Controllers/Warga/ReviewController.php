<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Menampilkan halaman untuk memberi ulasan dan melihat ulasan yang sudah ada.
     */
    public function index()
    {
        $user = Auth::user();

        // Ambil permohonan selesai yang belum diulas
        $reviewableApplications = $user->applications()
            ->where('status', 'SELESAI')
            ->whereDoesntHave('review')
            ->with('service')
            ->get();
        
        // Ambil ulasan yang sudah pernah dibuat
        $existingReviews = $user->reviews()
            ->with('application.service')
            ->latest('tanggal')
            ->get();

        return view('warga.reviews.index', compact('reviewableApplications', 'existingReviews'));
    }

    /**
     * Menyimpan ulasan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string',
        ]);

        $application = Application::findOrFail($request->application_id);

        // Pastikan warga hanya bisa mengulas permohonan miliknya
        abort_if($application->user_id !== Auth::id(), 403);

        // Pastikan belum ada ulasan untuk permohonan ini
        abort_if($application->review()->exists(), 400, 'Anda sudah memberikan ulasan untuk permohonan ini.');

        Review::create([
            'application_id' => $application->id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'komentar' => $request->komentar,
            'tanggal' => now(),
        ]);

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}