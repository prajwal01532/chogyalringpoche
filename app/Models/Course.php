<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    use HasPublicImage;

    public const FORMATS = [
        'online' => 'Online',
        'in_person' => 'In person',
        'hybrid' => 'Online & in person',
    ];

    public const LEVELS = [
        'all' => 'All levels',
        'beginner' => 'Beginner',
        'intermediate' => 'Intermediate',
        'advanced' => 'Advanced',
    ];

    public const LANGUAGES = [
        'en' => 'English',
        'zh' => 'Chinese',
        'en_zh' => 'English & Chinese',
    ];

    protected $guarded = [];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'release_date' => 'date',
        'price' => 'decimal:2',
        'lessons_count' => 'integer',
        'access_days' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function lessons(): HasMany
    {
        return $this->hasMany(CourseLesson::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Run after the admin saves a course:
     * - a course with lessons always has a free preview (if none is marked, the first lesson becomes free);
     * - the lesson count follows the real number of lessons.
     */
    public function syncLessonSettings(): void
    {
        $lessons = $this->lessons()->get();

        if ($lessons->isEmpty()) {
            return;
        }

        if (!$lessons->contains('is_free', true)) {
            $lessons->first()->update(['is_free' => true]);
        }

        if ((int) $this->lessons_count !== $lessons->count()) {
            $this->update(['lessons_count' => $lessons->count()]);
        }
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Dated courses first (latest start first), self-paced courses last.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByRaw('start_date IS NULL')->orderBy('start_date', 'desc')->orderBy('id', 'desc');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->image_path);
    }

    public function getFormatLabelAttribute(): string
    {
        return __('site.courses_page.formats.' . $this->format);
    }

    public function getLevelLabelAttribute(): string
    {
        return __('site.courses_page.levels.' . $this->level);
    }

    public function getLanguageLabelAttribute(): string
    {
        return __('site.courses_page.languages.' . $this->language);
    }

    public function getPriceLabelAttribute(): string
    {
        if ($this->price === null || (float) $this->price == 0.0) {
            return __('site.courses_page.free');
        }

        $amount = (float) $this->price == floor((float) $this->price)
            ? number_format((float) $this->price, 0)
            : number_format((float) $this->price, 2);

        // "$9.99" for the main USD catalogue price, "EUR 19" for other currencies
        return $this->currency === 'USD' ? '$' . $amount : $this->currency . ' ' . $amount;
    }

    // ----- Catalogue: release schedule, social keyword, PDF workbook -----

    /** Released courses can be bought; a course with a future release date is shown as "coming soon". */
    public function isReleased(): bool
    {
        return $this->release_date === null || $this->release_date->startOfDay()->lte(now());
    }

    public function scopeReleased(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('release_date')->orWhereDate('release_date', '<=', now()->toDateString()));
    }

    /** "Jan 14, 2027" when the course opens. */
    public function getReleaseLabelAttribute(): ?string
    {
        if (!$this->release_date) {
            return null;
        }

        return app()->getLocale() === 'zh'
            ? $this->release_date->format('Y年m月d日')
            : $this->release_date->format('M d, Y');
    }

    /** Stored in capitals without spaces, e.g. "TUMMO", so "tummo", "Tummo " and "TUMMO" all match. */
    public function setSocialKeywordAttribute(?string $value): void
    {
        $value = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $value));
        $this->attributes['social_keyword'] = $value === '' ? null : $value;
    }

    /** Short link for bios and automated DMs: https://www.chogyalrinpoche.com/c/tummo */
    public function getShortUrlAttribute(): ?string
    {
        return $this->social_keyword ? route('courses.short', strtolower($this->social_keyword)) : null;
    }

    /** "4 lessons · 15 min" for the catalogue card. */
    public function getCatalogueMetaAttribute(): string
    {
        // Real lessons when the query counted them (withCount lessons as lesson_rows), else the planned count
        $count = (int) ($this->lesson_rows ?: $this->lessons_count);

        return implode(' · ', array_filter([
            $count > 0 ? trans_choice('site.courses_page.lessons_count', $count, ['count' => $count]) : null,
            $this->duration,
        ]));
    }

    /** "Lifetime access" or "365 days of access". */
    public function getAccessLabelAttribute(): string
    {
        return $this->access_days
            ? trans_choice('site.courses_page.access_days', $this->access_days, ['days' => $this->access_days])
            : __('site.courses_page.access_lifetime');
    }

    /**
     * A student's progress: lessons done, percent, and viewing time left (from the lessons' durations).
     *
     * @return array{total: int, done: int, percent: int, seconds_left: int, time_left: string, completed_ids: \Illuminate\Support\Collection}
     */
    public function progressFor(?Student $student): array
    {
        $lessons = $this->relationLoaded('lessons') ? $this->lessons : $this->lessons()->get();
        $doneIds = $student ? $student->completedLessonIds($this->id) : collect();

        $total = $lessons->count();
        $done = $lessons->whereIn('id', $doneIds)->count();
        $secondsLeft = $lessons->whereNotIn('id', $doneIds)->sum(fn (CourseLesson $l) => $l->duration_seconds);

        return [
            'total' => $total,
            'done' => $done,
            'percent' => $total ? (int) round($done / $total * 100) : 0,
            'seconds_left' => $secondsLeft,
            'time_left' => self::formatSeconds($secondsLeft),
            'completed_ids' => $doneIds,
        ];
    }

    /** 0 → "", 480 → "8 min", 4500 → "1 h 15 min". */
    public static function formatSeconds(int $seconds): string
    {
        if ($seconds <= 0) {
            return '';
        }

        $minutes = (int) ceil($seconds / 60);
        $hours = intdiv($minutes, 60);
        $minutes %= 60;

        return trim(($hours ? $hours . ' h ' : '') . ($minutes ? $minutes . ' min' : ''));
    }

    /** Is the PDF workbook uploaded on this copy of the site? */
    public function hasWorkbook(): bool
    {
        return filled($this->workbook_path) && Storage::disk('local')->exists($this->workbook_path);
    }

    /** File name the buyer downloads, e.g. "foundations-of-tummo-workbook.pdf". */
    public function getWorkbookDownloadNameAttribute(): string
    {
        return \Illuminate\Support\Str::slug($this->title) . '-workbook.pdf';
    }

    /**
     * Human-readable start, e.g. "Mar 04, 2027" or "Self-paced".
     */
    public function getStartLabelAttribute(): string
    {
        if (!$this->start_date) {
            return __('site.courses_page.self_paced');
        }

        return app()->getLocale() === 'zh'
            ? $this->start_date->format('Y年m月d日')
            : $this->start_date->format('M d, Y');
    }

    /**
     * YouTube video id from a watch, share, embed or shorts link.
     */
    public function getYoutubeIdAttribute(): ?string
    {
        if (!$this->intro_video_url) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $this->intro_video_url, $m)) {
            return $m[1];
        }

        return null;
    }
}
