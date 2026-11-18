<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    /**
     * Menampilkan halaman riwayat permohonan milik pengguna.
     */
    public function index()
    {
        $applications = Auth::user()->applications()->with('service')->latest('tanggal')->paginate(10);
        return view('warga.applications.index', compact('applications'));
    }

    /**
     * Menampilkan detail satu permohonan.
     */
    public function show(Application $application)
    {
        // Pastikan warga hanya bisa melihat permohonan miliknya sendiri
        abort_if($application->user_id !== Auth::id(), 403);

        $application->load(['service', 'documents', 'statusHistory']);
        return view('warga.applications.show', compact('application'));
    }

    public function destroy(Application $application)
    {
        // Biar aman: hanya boleh hapus kalau status masih MENUNGGU_VERIFIKASI
        if ($application->user_id !== auth()->id()) {
            abort(403);
        }
        if ($application->status !== 'MENUNGGU_VERIFIKASI') {
            return back()->with('success', 'Permohonan tidak bisa dihapus karena sudah diproses.');
        }
        // hapus dokumen2 kalau perlu
        $application->delete();
        return redirect()->route('warga.applications.index')->with('success', 'Permohonan berhasil dihapus.');
    }

    /**
     * Menampilkan form untuk mengajukan permohonan baru.
     */
    public function create()
    {
        $services = Service::orderBy('nama')->get();
        return view('warga.applications.create', compact('services'));
    }

    /**
     * Menyimpan permohonan baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'documents.*.nama_dokumen' => 'nullable|string',
            'documents.*.file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $application = Application::create([
            'user_id' => Auth::id(),
            'service_id' => $request->service_id,
            'status' => 'MENUNGGU_VERIFIKASI',
            'tanggal' => now(),
        ]);

        if ($request->has('documents')) {
            foreach ($request->documents as $doc) {
                if (isset($doc['file']) && isset($doc['nama_dokumen'])) {
                    $filePath = $doc['file']->store('documents/' . $application->id, 'public');
                    $application->documents()->create([
                        'nama_dokumen' => $doc['nama_dokumen'],
                        'file_path' => $filePath,
                    ]);
                }
            }
        }

        $application->statusHistory()->create([
            'changed_by' => Auth::id(),
            'to_status' => 'MENUNGGU_VERIFIKASI',
            'catatan' => 'Permohonan diajukan oleh warga',
            'tanggal' => now(),
        ]);

        return redirect()->route('warga.applications.index')->with('success', 'Permohonan berhasil diajukan!');
    }
}