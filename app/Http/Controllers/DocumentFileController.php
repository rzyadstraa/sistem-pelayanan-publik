<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\OutputDocument;
use App\Support\DocumentStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Membuka dokumen warga dari disk privat.
 * Hanya admin atau warga pemilik permohonan yang boleh mengakses.
 */
class DocumentFileController extends Controller
{
    /** Dokumen pendukung yang diunggah warga. */
    public function application(ApplicationDocument $document, Request $request)
    {
        return $this->serve($document->application, $document->file_path, $document->nama_dokumen, $request);
    }

    /** Dokumen hasil layanan yang diunggah petugas. */
    public function output(OutputDocument $document, Request $request)
    {
        return $this->serve($document->application, $document->file_path, $document->nomor_surat, $request);
    }

    private function serve(Application $application, ?string $path, ?string $name, Request $request)
    {
        $user = Auth::user();
        abort_unless($user->role === 'ADMIN' || $application->user_id === $user->id, 403);

        $disk = DocumentStorage::diskFor($path);
        abort_if($disk === null, 404, 'File tidak ditemukan.');

        $ext      = pathinfo($path, PATHINFO_EXTENSION);
        $fileName = Str::slug($name ?: 'dokumen') . ($ext ? ".{$ext}" : '');

        // ?download=1 untuk mengunduh, default dibuka di browser
        if ($request->boolean('download')) {
            return $disk->download($path, $fileName);
        }

        return $disk->response($path, $fileName, [], 'inline');
    }
}
