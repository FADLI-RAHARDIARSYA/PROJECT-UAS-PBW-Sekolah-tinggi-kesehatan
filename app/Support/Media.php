<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class Media
{
    public static function disk(): string
    {
        return (string) config('portal.media_disk', 'public');
    }

    public static function store(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, self::disk());
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk(self::disk())->url($path);
    }

    public static function delete(?string $path): void
    {
        if (blank($path) || str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'images/')) {
            return;
        }

        $disk = Storage::disk(self::disk());

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
