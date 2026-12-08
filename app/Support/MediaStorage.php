<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MediaStorage
{
    public static function disk(): string
    {
        return (string) config('filesystems.public_disk', 'public');
    }

    /**
     * Store an uploaded image with a randomized filename on the configured public disk.
     *
     * @throws RuntimeException When local storage is read-only (e.g. serverless without cloud disk).
     */
    public static function storeImage(UploadedFile $file, string $directory): string
    {
        $disk = self::disk();

        if ($disk === 'public' && self::isReadOnlyEnvironment()) {
            throw new RuntimeException(
                'Image upload requires cloud storage (e.g. S3/R2 via FILESYSTEM_PUBLIC_DISK=s3) when running in a read-only serverless environment.'
            );
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = Str::random(40) . '.' . $extension;

        $path = $file->storeAs($directory, $filename, $disk);

        if ($path === false) {
            throw new RuntimeException('Unable to store uploaded image.');
        }

        return $path;
    }

    public static function deleteImage(?string $path): void
    {
        if (! $path) {
            return;
        }

        try {
            Storage::disk(self::disk())->delete($path);
        } catch (\Throwable) {
            // Ignore cleanup failure on read-only environments
        }
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $disk = self::disk();

        if ($disk === 'public') {
            return asset('storage/' . ltrim($path, '/'));
        }

        return Storage::disk($disk)->url($path);
    }

    private static function isReadOnlyEnvironment(): bool
    {
        if (app()->runningUnitTests()) {
            return false;
        }

        return (bool) (env('VERCEL') || env('VERCEL_ENV'));
    }
}
