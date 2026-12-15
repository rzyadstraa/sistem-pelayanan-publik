<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\OutputDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\DocumentStorage;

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
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // Maksimal 10MB
        ]);

        $application = Application::findOrFail($request->application_id);

        // Halaman ini untuk menambah dokumen pada permohonan yang sudah SELESAI.
        // Dokumen pertama diunggah lewat tombol "Selesaikan Proses".
        if ($application->status !== 'SELESAI') {
            return back()->with('error', 'Dokumen hasil hanya bisa ditambahkan pada permohonan yang sudah selesai.');
        }

        $application->attachOutputDocument($request->file('file'), $request->nomor_surat);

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
        // Permohonan SELESAI harus selalu punya minimal satu dokumen hasil.
        if ($doc->application->outputDocuments()->count() <= 1) {
            return back()->with('error', 'Ini satu-satunya dokumen hasil. Unggah dokumen pengganti dulu, baru hapus yang salah.');
        }

        DocumentStorage::delete($doc->file_path);

        $doc->delete();

        return back()->with('success', 'Dokumen berhasil dihapus!');
    }
}
