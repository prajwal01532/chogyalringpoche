<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait HasPublicImage
{
    /**
     * Resolve and return the correct public URL for a given image path.
     * If the image exists on the local disk but not on public, copy it over.
     */
    protected function resolveImageUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
            return $path;
        }

        // Clean leading slashes
        $cleanPath = ltrim($path, '/');

        // Strip leading storage/ if present to get clean relative path
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, 8);
        }

        try {
            // Target path inside public/storage/ for web access
            $targetPublicPath = public_path('storage/' . $cleanPath);

            // Always copy or sync if public file does not exist or is 0 bytes
            if (!file_exists($targetPublicPath) || filesize($targetPublicPath) === 0) {
                $dir = dirname($targetPublicPath);
                if (!is_dir($dir)) {
                    @mkdir($dir, 0755, true);
                }

                // Check all possible locations where Filament/Laravel stores upload files
                $sourcePath = null;
                if (file_exists(storage_path('app/' . $cleanPath))) {
                    $sourcePath = storage_path('app/' . $cleanPath);
                } elseif (file_exists(storage_path('app/public/' . $cleanPath))) {
                    $sourcePath = storage_path('app/public/' . $cleanPath);
                } elseif (file_exists(storage_path('app/private/' . $cleanPath))) {
                    $sourcePath = storage_path('app/private/' . $cleanPath);
                }

                if ($sourcePath && file_exists($sourcePath)) {
                    @copy($sourcePath, $targetPublicPath);
                } elseif (Storage::disk('public')->exists($cleanPath)) {
                    @file_put_contents($targetPublicPath, Storage::disk('public')->get($cleanPath));
                } elseif (Storage::disk('local')->exists($cleanPath)) {
                    @file_put_contents($targetPublicPath, Storage::disk('local')->get($cleanPath));
                }
            }
        } catch (\Exception $e) {
            // Silence filesystem errors
        }

        // If file exists directly inside public (e.g. public/images/herosection.png)
        if (file_exists(public_path($cleanPath))) {
            return asset($cleanPath);
        }

        return asset('storage/' . $cleanPath);
    }
}
