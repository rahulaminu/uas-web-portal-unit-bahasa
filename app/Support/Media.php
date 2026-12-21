<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class Media
{
    public static function store(?UploadedFile $file, ?string $oldPath, string $directory): ?string
    {
        if ($file === null) {
            return $oldPath;
        }

        $path = $file->store($directory, config('filesystems.media_disk', 'public'));

        if ($oldPath && $oldPath !== $path) {
            self::delete($oldPath);
        }

        return $path;
    }

    public static function delete(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, ['images/', 'http://', 'https://', '/'])) {
            return;
        }

        Storage::disk(config('filesystems.media_disk', 'public'))->delete($path);
    }
}
