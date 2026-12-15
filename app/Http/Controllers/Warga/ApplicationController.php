<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\DocumentStorage;

class ApplicationController extends Controller
{
    /**
     * Menampilkan halaman riwayat permohonan milik pengguna.
     */
    public function index()
    {
        $applications = Auth::user()->applications()
            ->with(['service', 'documents', 'statusHistory'])
            ->latest('tanggal')
            ->paginate(10);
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
            return back()->with('error', 'Permohonan tidak bisa dihapus karena sudah diproses.');
        }

        // Hapus juga file dokumen pendukungnya dari storage
        foreach ($application->documents as $document) {
            DocumentStorage::delete($document->file_path);
        }
        $application->delete();
        return redirect()->route('warga.applications.index')->with('success', 'Permohonan berhasil dihapus.');
    }

    /**
     * Menampilkan form untuk mengajukan permohonan baru.
     */
    public function create(Request $request)
    {
        $services = Service::orderBy('nama')->get();

        // "Ajukan Ulang" dari permohonan yang ditolak: layanan langsung terpilih
        $selectedServiceId = $request->integer('service') ?: null;

        return view('warga.applications.create', compact('services', 'selectedServiceId'));
    }

    /**
     * Menyimpan permohonan baru ke database.
     */
    public function store(Request $request)
    {
        // Minimal satu dokumen pendukung, dan setiap baris dokumen harus lengkap (nama + file)
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'documents' => 'required|array|min:1',
            'documents.*.nama_dokumen' => 'required|string|max:255',
            'documents.*.file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'documents.required' => 'Unggah minimal satu dokumen pendukung.',
            'documents.min' => 'Unggah minimal satu dokumen pendukung.',
            'documents.*.nama_dokumen.required' => 'Nama dokumen wajib diisi.',
            'documents.*.file.required' => 'File dokumen wajib dipilih.',
            'documents.*.file.mimes' => 'File dokumen harus berupa PDF, JPG, atau PNG.',
            'documents.*.file.max' => 'Ukuran file dokumen maksimal 5 MB.',
        ]);

        $application = Application::create([
            'user_id' => Auth::id(),
            'service_id' => $request->service_id,
            'status' => 'MENUNGGU_VERIFIKASI',
            'tanggal' => now(),
        ]);

        foreach ($request->documents as $doc) {
            $application->documents()->create([
                'nama_dokumen' => $doc['nama_dokumen'],
                'file_path'    => $doc['file']->store('documents/' . $application->id, DocumentStorage::DISK),
            ]);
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