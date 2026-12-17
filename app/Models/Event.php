<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasPublicImage;

class Event extends Model
{
    use HasPublicImage;

    protected $guarded = [];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Resolve the public URL of the event image.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->image_path);
    }

    /**
     * Get the translated title.
     */
    public function getTitleAttribute($value)
    {
        $locale = app()->getLocale();
        if ($locale !== 'en') {
            $translated = $this->getTranslatedField('title');
            if ($translated) {
                return $translated;
            }
            return \App\Helpers\TranslationHelper::translate($value, $locale);
        }
        return $value;
    }

    /**
     * Get the translated description.
     */
    public function getDescriptionAttribute($value)
    {
        $locale = app()->getLocale();
        if ($locale !== 'en') {
            $translated = $this->getTranslatedField('desc');
            if ($translated) {
                return $translated;
            }
            return \App\Helpers\TranslationHelper::translate($value, $locale);
        }
        return $value;
    }

    /**
     * Get the translated location.
     */
    public function getLocationAttribute($value)
    {
        $locale = app()->getLocale();
        if ($locale !== 'en') {
            $translated = $this->getTranslatedField('location');
            if ($translated) {
                return $translated;
            }
            return \App\Helpers\TranslationHelper::translate($value, $locale);
        }
        return $value;
    }

    /**
     * Helper to find translation in language files by matching the English title.
     */
    protected function getTranslatedField(string $field): ?string
    {
        $locale = app()->getLocale();
        $data = __("site.events_page.data", [], $locale);
        if (!is_array($data)) {
            return null;
        }

        $englishData = __("site.events_page.data", [], 'en');
        if (!is_array($englishData)) {
            return null;
        }

        $title = $this->attributes['title'] ?? '';
        foreach ($englishData as $key => $item) {
            if (isset($item['title']) && strtolower(trim($item['title'])) === strtolower(trim($title))) {
                if (isset($data[$key][$field]) && $data[$key][$field] !== '') {
                    return $data[$key][$field];
                }
            }
        }

        return null;
    }
}

