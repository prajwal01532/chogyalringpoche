<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class TranslationHelper
{
    /**
     * Translate text dynamically using Google Translate API with caching.
     */
    public static function translate(?string $text, string $locale): string
    {
        if (empty(trim($text))) {
            return $text ?? '';
        }

        $locale = strtolower($locale);
        if ($locale === 'en') {
            return $text;
        }

        $apiTarget = $locale === 'zh' ? 'zh-CN' : $locale;
        $cacheKey = "auto_trans_" . md5($text . "_" . $apiTarget);

        return Cache::remember($cacheKey, now()->addDays(30), function() use ($text, $apiTarget) {
            try {
                $response = Http::get("https://translate.googleapis.com/translate_a/single", [
                    'client' => 'gtx',
                    'sl' => 'auto',
                    'tl' => $apiTarget,
                    'dt' => 't',
                    'q' => $text,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data[0]) && is_array($data[0])) {
                        $translated = '';
                        foreach ($data[0] as $sentence) {
                            if (isset($sentence[0])) {
                                $translated .= $sentence[0];
                            }
                        }
                        if ($translated !== '') {
                            return $translated;
                        }
                    }
                }
            } catch (\Exception $e) {
                // Fail silently
            }
            return $text;
        });
    }
}
