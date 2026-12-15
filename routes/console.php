<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Pindahkan dokumen warga lama dari storage/app/public (bisa dibuka lewat URL
| /storage tanpa login) ke storage/app/private. Aman dijalankan berulang kali.
*/
Artisan::command('documents:make-private', function () {
    $public  = \Illuminate\Support\Facades\Storage::disk('public');
    $private = \Illuminate\Support\Facades\Storage::disk(\App\Support\DocumentStorage::DISK);
    $moved = 0;

    foreach (['documents', 'outputs'] as $folder) {
        foreach ($public->allFiles($folder) as $path) {
            if (! $private->exists($path)) {
                $private->writeStream($path, $public->readStream($path));
            }
            $public->delete($path);
            $moved++;
        }
        $public->deleteDirectory($folder);
    }

    $this->info("{$moved} file dipindahkan ke penyimpanan privat.");
})->purpose('Pindahkan dokumen warga dari disk public ke disk privat');
