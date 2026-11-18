<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\OutputDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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

        $path = $document->file_path;                       // kolom path di DB
        $disk = Storage::disk('public');                    // sesuaikan bila pakai disk lain

        if (! $disk->exists($path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        $ext      = pathinfo($path, PATHINFO_EXTENSION);
        $fileName = ($document->nomor_surat ?: 'dokumen').($ext ? ".{$ext}" : '');
        $mime     = $disk->mimeType($path) ?? 'application/octet-stream';

        // === PREVIEW ===
        if ($request->boolean('preview')) {
            // Ambil absolute path untuk local/public disk
            $absolutePath = method_exists($disk, 'path')
                ? $disk->path($path)                     // public disk (local driver)
                : storage_path('app/public/'.$path);     // fallback

            return response()->file($absolutePath, [
                'Content-Type'        => $mime,
                'Content-Disposition' => 'inline; filename="'.$fileName.'"',
            ]);
        }

        // === DOWNLOAD ===
        return $disk->download($path, $fileName);          // attachment
    }
}
