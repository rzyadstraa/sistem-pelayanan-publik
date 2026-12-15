<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

/**
 * Dokumen warga (pendukung & hasil) disimpan di disk privat "local"
 * (storage/app/private) agar tidak bisa dibuka lewat URL /storage tanpa login.
 *
 * File lama yang masih ada di disk "public" tetap bisa dibaca sampai
 * dipindahkan dengan: php artisan documents:make-private
 */
class DocumentStorage
{
    public const DISK = 'local';

    private const LEGACY_DISK = 'public';

    /** Disk tempat file ini berada, atau null jika file tidak ditemukan. */
    public static function diskFor(?string $path): ?Filesystem
    {
        if (! $path) {
            return null;
        }

        foreach ([self::DISK, self::LEGACY_DISK] as $name) {
            $disk = Storage::disk($name);
            if ($disk->exists($path)) {
                return $disk;
            }
        }

        return null;
    }

    public static function delete(?string $path): void
    {
        self::diskFor($path)?->delete($path);
    }
}
