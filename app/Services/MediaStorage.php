<?php

namespace App\Services;

use App\Models\MediaFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorage
{
    /**
     * Simpan file upload ke database (dan disk lokal sebagai fallback) dan kembalikan path relatifnya.
     */
    public static function storeUploadedFile(UploadedFile $file, string $directory): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $directory = trim($directory, '/');
        $path = $directory . '/' . Str::random(40) . '.' . $ext;
        $binary = file_get_contents($file->getRealPath());
        $mime = $file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream';

        return self::storeBinary($binary, $path, $mime);
    }

    /**
     * Simpan konten biner ke database (media_files) dan disk public.
     */
    public static function storeBinary(string $binary, string $path, string $mimeType = 'application/octet-stream'): string
    {
        $cleanPath = ltrim($path, '/');

        if (Schema::hasTable('media_files')) {
            MediaFile::updateOrCreate(
                ['path' => $cleanPath],
                [
                    'mime_type' => $mimeType,
                    'content'   => base64_encode($binary),
                    'size'      => strlen($binary),
                ]
            );
        }

        try {
            Storage::disk('public')->put($cleanPath, $binary);
        } catch (\Throwable $e) {
            // Abaikan kegagalan write disk pada container stateless
        }

        return $cleanPath;
    }

    /**
     * Hapus media dari database dan disk public.
     */
    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        $cleanPath = ltrim($path, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, strlen('storage/'));
        }

        if ($cleanPath === '') {
            return;
        }

        if (Schema::hasTable('media_files')) {
            MediaFile::where('path', $cleanPath)->delete();
        }

        try {
            if (Storage::disk('public')->exists($cleanPath)) {
                Storage::disk('public')->delete($cleanPath);
            }
        } catch (\Throwable $e) {
            // Abaikan
        }
    }
}
