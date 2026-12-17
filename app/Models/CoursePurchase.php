<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoursePurchase extends Model
{
    public const PAID = 'paid';
    public const REFUNDED = 'refunded';
    public const DISPUTED = 'disputed';

    public const STATUSES = [
        self::PAID => 'Paid (unlocked)',
        self::REFUNDED => 'Refunded (locked)',
        self::DISPUTED => 'Disputed (locked)',
    ];

    protected $guarded = [];

    protected $casts = [
        'amount' => 'integer',
        'paid_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /** Paid and not expired: unlocks the course. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::PAID)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    public function isActive(): bool
    {
        return $this->status === self::PAID && !$this->isExpired();
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->lte(now());
    }

    /** When access to a course bought now ends: null = lifetime (the course has no access period). */
    public static function expiryFor(Course $course, ?Carbon $from = null): ?Carbon
    {
        return $course->access_days ? ($from ?? now())->copy()->addDays($course->access_days) : null;
    }

    /** Whole days of access left (0 on the last day), or null for lifetime access. */
    public function getDaysLeftAttribute(): ?int
    {
        if ($this->expires_at === null) {
            return null;
        }

        return max(0, (int) floor(now()->diffInDays($this->expires_at, false)));
    }

    public function getAmountLabelAttribute(): string
    {
        if ($this->amount === null) {
            return 'Given by admin';
        }

        return $this->currency . ' ' . number_format($this->amount / 100, 2);
    }
}
