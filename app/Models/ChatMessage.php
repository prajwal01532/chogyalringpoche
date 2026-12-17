<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One message in a user's chat with Chogyal Rinpoche. Messages from the admin side (from_admin)
 * appear as written by Rinpoche; read_at is set when the other side has seen it.
 */
class ChatMessage extends Model
{
    /** Name and photo shown for the admin side of every chat. */
    public const RINPOCHE_NAME = 'Chogyal Rinpoche';

    public const RINPOCHE_AVATAR = 'images/chogyal-rinpoche-avatar.jpg';

    public const MAX_LENGTH = 2000;

    protected $guarded = [];

    protected $casts = [
        'from_admin' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Messages written by users that no admin has read yet. */
    public function scopeUnreadByAdmin(Builder $query): Builder
    {
        return $query->where('from_admin', false)->whereNull('read_at');
    }

    /** Messages from Rinpoche that the user has not read yet. */
    public function scopeUnreadByStudent(Builder $query): Builder
    {
        return $query->where('from_admin', true)->whereNull('read_at');
    }

    /** What the user's chat box receives (times in ISO 8601, shown in the reader's own time zone). */
    public function toChatArray(): array
    {
        return [
            'id' => $this->id,
            'mine' => !$this->from_admin,
            'body' => $this->body,
            'at' => $this->created_at->toIso8601String(),
            'read' => $this->read_at !== null,
        ];
    }

    public static function rinpocheAvatarUrl(): string
    {
        return asset(self::RINPOCHE_AVATAR);
    }
}
