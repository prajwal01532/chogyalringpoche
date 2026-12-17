<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasPublicImage;

class SiteContent extends Model
{
    use HasPublicImage;

    protected $guarded = [];

    protected $attributes = [
        'section' => 'general',
        'type' => 'text',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('site_settings_raw');
        });
        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('site_settings_raw');
        });
    }

    /**
     * Cached helper to fetch all site settings in a single fast call.
     */
    public static function getAllSettings(): array
    {
        // Cache only raw DB values. Image URLs are resolved per request so they
        // use the current host (caching absolute URLs once baked in http://localhost).
        $records = \Illuminate\Support\Facades\Cache::remember('site_settings_raw', 86400, function () {
            return self::query()->get(['key', 'value', 'type'])
                ->map(fn ($item) => ['key' => $item->key, 'value' => $item->value, 'type' => $item->type])
                ->all();
        });

        static $resolver = null;
        $resolver ??= new self;

        $settings = [];
        foreach ($records as $item) {
            $key = $item['key'];
            $value = $item['value'];
            if ($value && is_string($value)) {
                $isImageKey = (bool) preg_match('/(_image|_img|_photo|_icon|_avatar|_banner|hero_bg)$/i', $key);
                $isImagePath = ($item['type'] === 'image' || $isImageKey) && !str_contains($value, ' ');
                if ($isImagePath) {
                    $value = $resolver->resolveImageUrl($value);
                }
            }
            $settings[$key] = $value;
        }
        return $settings;
    }

    /**
     * Helper to get a resolved value by its key.
     * Automatically resolves image paths if the content type is 'image'.
     */
    public static function getValue(string $key, ?string $default = null): ?string
    {
        $settings = self::getAllSettings();
        if (array_key_exists($key, $settings)) {
            return $settings[$key];
        }

        return $default;
    }
}

