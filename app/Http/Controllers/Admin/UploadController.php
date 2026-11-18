<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\OutputDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    /**
     * Menampilkan daftar permohonan yang telah selesai untuk diunggah hasilnya.
     */
    public function index()
    {
        $completedApplications = Application::where('status', 'SELESAI')
            ->with(['user.profile', 'service', 'outputDocuments'])
            ->latest('tanggal')
            ->get();

        return view('admin.uploads.index', compact('completedApplications'));
    }

    /**
     * Menyimpan file hasil layanan yang diunggah.
     */
    public function store(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'nomor_surat' => 'required|string|max:255',
            'nama_dokumen' => 'nullable|string|max:255',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // Maksimal 10MB
        ]);

        $application = Application::findOrFail($request->application_id);

        $file = $request->file('file');
        $filePath = $file->store('outputs/' . $application->id, 'public');

        $application->outputDocuments()->create([
            'nomor_surat'   => $request->nomor_surat,
            'nama_dokumen'  => $request->nama_dokumen ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'original_name' => $file->getClientOriginalName(),
            'file_path'     => $filePath,
            'tanggal_upload'=> now(),
        ]);

        $application->statusHistory()->create([
            'changed_by'   => Auth::id(),
            'from_status'  => 'SELESAI',
            'to_status'    => 'SELESAI',
            'catatan'      => 'Dokumen hasil layanan diunggah: ' . $request->nomor_surat,
            'tanggal'      => now()
        ]);

        return back()->with('success', 'Dokumen berhasil diunggah!');
    }

    /**
     * Hapus file yang salah upload.
     */
    public function destroy(OutputDocument $doc)
    {
        if ($doc->file_path && Storage::disk('public')->exists($doc->file_path)) {
            Storage::disk('public')->delete($doc->file_path);
        }

        $doc->delete();

        return back()->with('success', 'Dokumen berhasil dihapus!');
    }
}
