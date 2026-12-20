<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\TranslationHelper;
use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;

/** resources/views/livewire/about.blade.php + App\Livewire\About, with the view's $getSetting closure run here. */
class AboutController extends Controller
{
    /** Text settings used by the view (setting key => fallback translation key). */
    private const TEXT_KEYS = [
        'about_subtitle', 'about_name', 'about_titles', 'about_birth_info',
        'about_bio_p1', 'about_bio_p2', 'about_bio_quote', 'about_bio_quote_author',
        'about_monastic_heading',
        'about_monastic_c1_title', 'about_monastic_c1_desc',
        'about_monastic_c2_title', 'about_monastic_c2_desc',
        'about_monastic_c3_title', 'about_monastic_c3_desc',
        'about_east_west_title', 'about_east_west_desc', 'about_east_west_link',
        'about_humanitarian_heading',
        'about_bia_title', 'about_bia_subtitle', 'about_bia_desc',
        'about_orphanage_title', 'about_orphanage_desc',
        'about_music_title', 'about_music_desc',
        'about_yushu_title', 'about_yushu_desc',
        'about_banner_quote', 'about_banner_quote_author',
    ];

    /** Image settings (the view's asset() defaults are applied by the React page when these are null). */
    private const IMAGE_KEYS = [
        'about_bio_image', 'about_monastic_c1_image', 'about_monastic_c2_image', 'about_monastic_c3_image',
        'about_east_west_image', 'about_bia_image', 'about_orphanage_image', 'about_music_image', 'about_yushu_image',
    ];

    public function show()
    {
        $settings = SiteContent::getAllSettings();

        $getSetting = function ($key, $default = null) use ($settings) {
            $cleanKey = str_starts_with($key, 'about_') ? substr($key, 6) : $key;
            $transKey = "site.about.{$cleanKey}";
            if (App::getLocale() !== 'en') {
                if (Lang::has($transKey)) {
                    return __($transKey);
                }
                $value = $settings[$key] ?? $default;
                if (is_string($value) && ! empty(trim($value)) && ! filter_var($value, FILTER_VALIDATE_URL) && ! preg_match('/\.(jpg|jpeg|png|gif|webp|svg|pdf)$/i', $value)) {
                    return TranslationHelper::translate($value, App::getLocale());
                }

                return $value;
            }

            return $settings[$key] ?? $default;
        };

        $texts = [];
        foreach (self::TEXT_KEYS as $key) {
            $texts[$key] = $getSetting($key, __('site.about.'.substr($key, 6)));
        }
        // <h1>{!! preg_replace(<br> → <br class="hidden sm:inline" />) !!}
        $texts['about_name_html'] = preg_replace('/<br\s*\/?>/i', '<br class="hidden sm:inline" />', (string) $texts['about_name']);

        foreach (self::IMAGE_KEYS as $key) {
            $texts[$key] = $getSetting($key);
        }

        return response()->json([
            'title' => 'About Chogyal Rinpoche - Wisdom & Compassion',
            'description' => 'Learn about Chogyal Rinpoche’s life journey, the East-West legacy, and the humanitarian work of the BIA Foundation and Sertshang Home.',
            'texts' => $texts,
        ]);
    }
}
