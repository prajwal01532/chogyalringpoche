<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageOptimizer
{
    /**
     * Compress an image file so its size is <= $maxBytes (default 250 KB).
     */
    public static function optimize(string $filePath, int $maxBytes = 250000): void
    {
        if (!file_exists($filePath) || filesize($filePath) <= $maxBytes) {
            return;
        }

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            return;
        }

        try {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($filePath);

            // Scale down if dimensions exceed 1920px
            if ($image->width() > 1920 || $image->height() > 1920) {
                $image->scale(width: 1920);
            }

            $quality = 85;
            do {
                if ($extension === 'png') {
                    // For PNGs, scale down dimensions if file size is too large
                    $image->scale(width: (int) ($image->width() * 0.9));
                    $encoded = $image->toPng();
                } elseif ($extension === 'webp') {
                    $encoded = $image->toWebp(quality: $quality);
                    $quality -= 10;
                } else {
                    $encoded = $image->toJpeg(quality: $quality);
                    $quality -= 10;
                }

                $encoded->save($filePath);
                clearstatcache(true, $filePath);
                $fileSize = filesize($filePath);

                if ($fileSize <= $maxBytes) {
                    break;
                }

                if ($quality < 35 && $extension !== 'png') {
                    $image->scale(width: (int) ($image->width() * 0.85));
                    $quality = 80;
                }

                if ($image->width() < 200) {
                    break;
                }
            } while ($fileSize > $maxBytes);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Image optimization failed for {$filePath}: " . $e->getMessage());
        }
    }
}
