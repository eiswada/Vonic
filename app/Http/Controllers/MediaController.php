<?php

namespace App\Http\Controllers;

use App\Models\MediaFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function show(string $path)
    {
        $cleanPath = ltrim($path, '/');
        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            abort(404);
        }

        if (Storage::disk('public')->exists($cleanPath)) {
            $fullPath = Storage::disk('public')->path($cleanPath);
            return response()->file($fullPath, [
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }

        if (Schema::hasTable('media_files')) {
            $media = MediaFile::where('path', $cleanPath)->first();
            if ($media) {
                $binary = base64_decode($media->content, true);
                if ($binary !== false) {
                    return response($binary, 200, [
                        'Content-Type'  => $media->mime_type ?: 'application/octet-stream',
                        'Cache-Control' => 'public, max-age=31536000, immutable',
                    ]);
                }
            }
        }

        abort(404);
    }
}
