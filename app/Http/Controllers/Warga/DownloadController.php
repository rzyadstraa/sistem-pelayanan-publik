<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\OutputDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\DocumentStorage;
use Illuminate\Support\Str;

class DownloadController extends Controller
{
    /**
     * Daftar permohonan SELESAI + dokumennya.
     */
    public function index()
    {
        $completedApplications = Auth::user()->applications()
            ->where('status', 'SELESAI')
            ->with(['service', 'outputDocuments'])
            ->latest('tanggal')
            ->get();

        return view('warga.downloads.index', compact('completedApplications'));
    }

    /**
     * Preview (inline) atau download (attachment) dokumen.
     * Gunakan query ?preview=1 untuk membuka di tab baru.
     */
    public function download(OutputDocument $document, Request $request)
    {
        // Pastikan pemilik dokumen
        abort_if($document->application->user_id !== Auth::id(), 403);

        $path = $document->file_path;
        $disk = DocumentStorage::diskFor($path);            // disk privat, atau disk lama (public)

        if ($disk === null) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        $ext      = pathinfo($path, PATHINFO_EXTENSION);
        $fileName = Str::slug($document->nomor_surat ?: 'dokumen').($ext ? ".{$ext}" : '');

        // === PREVIEW ===
        if ($request->boolean('preview')) {
            return $disk->response($path, $fileName, [], 'inline');
        }

        // === DOWNLOAD ===
        return $disk->download($path, $fileName);          // attachment
    }
}
