<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseLesson extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_free' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * The one place that decides who may watch a lesson.
     * Free lessons play for everyone. Paid lessons play for a signed-in site admin (to check videos)
     * and for a student who bought this course (a paid purchase recorded from a verified Dodo webhook).
     */
    public function isUnlockedFor($user = null, ?Student $student = null): bool
    {
        if ($this->is_free) {
            return true;
        }

        // A signed-in user only gets the courses they bought, even if an admin is signed in in the same
        // browser. The admin preview (every lesson unlocked) applies only when no user is signed in.
        if ($student !== null) {
            return $student->ownsCourse((int) $this->course_id);
        }

        return $user !== null;
    }

    /**
     * Length in seconds from the admin's free-text duration: "24:10", "1:02:03", "5 min", "1 h 20 min", "90 s", "12".
     * A bare number means minutes. Unknown formats count as 0.
     */
    public function getDurationSecondsAttribute(): int
    {
        $text = strtolower(trim((string) $this->duration));
        if ($text === '') {
            return 0;
        }

        if (preg_match('/^(\d+):(\d{1,2})(?::(\d{1,2}))?$/', $text, $m)) {
            return isset($m[3]) ? $m[1] * 3600 + $m[2] * 60 + $m[3] : $m[1] * 60 + $m[2];
        }

        if (preg_match('/^\d+(\.\d+)?$/', $text)) {
            return (int) round((float) $text * 60);
        }

        $seconds = 0;
        preg_match_all('/(\d+(?:\.\d+)?)\s*(h|hr|hrs|hour|hours|m|min|mins|minute|minutes|s|sec|secs|second|seconds|分钟|分|秒|小时)/u', $text, $parts, PREG_SET_ORDER);
        foreach ($parts as [, $n, $unit]) {
            $seconds += (float) $n * match (true) {
                in_array($unit, ['h', 'hr', 'hrs', 'hour', 'hours', '小时'], true) => 3600,
                in_array($unit, ['s', 'sec', 'secs', 'second', 'seconds', '秒'], true) => 1,
                default => 60,
            };
        }

        return (int) round($seconds);
    }

    /**
     * Privacy-friendly embed URL for a YouTube or Vimeo link, or null if the link is not recognised.
     */
    public function getEmbedUrlAttribute(): ?string
    {
        $url = (string) $this->video_url;

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0&modestbranding=1';
        }

        // vimeo.com/123456789, vimeo.com/123456789/abcdef (private link hash), player.vimeo.com/video/123456789?h=abcdef
        if (preg_match('~vimeo\.com/(?:video/)?(\d+)(?:/([A-Za-z0-9]+))?(?:\?(?:.*&)?h=([A-Za-z0-9]+))?~', $url, $m)) {
            $hash = !empty($m[2]) ? $m[2] : ($m[3] ?? null);
            return 'https://player.vimeo.com/video/' . $m[1] . ($hash ? '?h=' . $hash : '');
        }

        return null;
    }
}
