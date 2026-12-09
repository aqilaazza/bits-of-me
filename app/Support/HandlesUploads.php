<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesUploads
{
    /**
     * Store an uploaded file on the public disk, replacing an old file when provided.
     */
    protected function storeUpload(?UploadedFile $file, string $directory, ?string $old = null): ?string
    {
        if ($file === null) {
            return $old;
        }

        if ($old !== null) {
            Storage::disk('public')->delete($old);
        }

        return $file->store($directory, 'public');
    }

    /**
     * Delete a file from the public disk.
     */
    protected function deleteUpload(?string $path): void
    {
        if ($path !== null) {
            Storage::disk('public')->delete($path);
        }
    }
}
