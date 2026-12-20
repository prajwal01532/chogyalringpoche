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

    /** Largest file a chat message can carry, in KB (25 MB). Bigger videos: share a link instead. */
    public const ATTACHMENT_MAX_KB = 25600;

    /** File types that can be sent in the chat (never html/svg/scripts). */
    public const ATTACHMENT_TYPES = [
        'jpg', 'jpeg', 'png', 'gif', 'webp', 'heic',
        'mp4', 'mov', 'webm', 'm4v',
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv', 'zip',
        // audio files and recorded voice messages (Chrome records WebM, Safari M4A, Firefox Ogg)
        'mp3', 'mpga', 'm4a', 'wav', 'ogg', 'oga', 'opus', 'weba', 'aac', 'adts',
    ];

    /** Longest voice message, in seconds (the recorder stops and sends at this point). */
    public const VOICE_MAX_SECONDS = 300;

    /** Shown in the browser (everything else is downloaded). */
    private const INLINE_MIMES = [
        'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'video/mp4', 'video/webm', 'video/quicktime', 'application/pdf',
        'audio/mpeg', 'audio/mp4', 'audio/x-m4a', 'audio/ogg', 'audio/wav', 'audio/x-wav', 'audio/webm', 'audio/aac', 'audio/opus',
    ];

    /** The emoji reactions offered in both chat boxes. */
    public const REACTIONS = ['👍', '❤️', '😂', '😮', '😢', '🙏'];

    protected $guarded = [];

    protected $casts = [
        'from_admin' => 'boolean',
        'read_at' => 'datetime',
        'removed_by_student_at' => 'datetime',
        'removed_by_admin_at' => 'datetime',
        'unsent_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Wake the other side's phone/computer with a notification (Web Push), even if the site is closed
        static::created(fn (self $message) => \App\Support\WebPush::chatMessage($message));
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** The message this one replies to. */
    public function replyTo(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reply_to_id');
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

    /** Messages from Rinpoche that the user has not read yet (and can still see). */
    public function scopeUnreadByStudent(Builder $query): Builder
    {
        return $query->where('from_admin', true)->whereNull('read_at')
            ->whereNull('unsent_at')->whereNull('removed_by_student_at');
    }

    /** What the user sees: everything except what they removed for themselves. */
    public function scopeVisibleToStudent(Builder $query): Builder
    {
        return $query->whereNull('removed_by_student_at');
    }

    /** What the admins see: everything except what an admin removed for themselves (users' removals stay visible). */
    public function scopeVisibleToAdmin(Builder $query): Builder
    {
        return $query->whereNull('removed_by_admin_at');
    }

    public function isUnsent(): bool
    {
        return $this->unsent_at !== null;
    }

    /** A short line of this message for a reply quote ("Hello, Asha" broadcasts show their subject). */
    public function snippet(int $length = 110): string
    {
        $parts = $this->broadcastParts();
        $text = $parts ? $parts['subject'] : $this->body;
        if (trim((string) $text) === '' && $this->hasAttachment()) {
            return $this->attachmentLabel();
        }

        return \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $text)), $length);
    }

    /**
     * What the user's chat box receives (times in ISO 8601, shown in the reader's own time zone).
     * An unsent message keeps its place but loses its text, for both the writer and the reader.
     */
    public function toChatArray(): array
    {
        $unsent = $this->isUnsent();
        $quoted = $this->reply_to_id ? $this->replyTo : null;

        return [
            'id' => $this->id,
            'mine' => !$this->from_admin,
            'unsent' => $unsent,
            'body' => $unsent ? '' : $this->body,
            'parts' => $unsent ? null : $this->broadcastParts(),
            'file' => $unsent ? null : $this->attachmentArray($this->studentFileUrl()),
            'at' => $this->created_at->toIso8601String(),
            'read' => $this->read_at !== null,
            'reply' => $unsent || !$quoted ? null : [
                'id' => $quoted->id,
                'mine' => !$quoted->from_admin,
                'unsent' => $quoted->isUnsent(),
                'text' => $quoted->isUnsent() ? '' : $quoted->snippet(),
            ],
            'reactions' => $unsent ? null : (array_filter([
                'mine' => $this->student_reaction,
                'theirs' => $this->admin_reaction,
            ]) ?: null),
        ];
    }

    /**
     * Where the user's chat box opens this message's file. The Blade site uses the signed-in route; the React
     * frontend (an /api/* request, Bearer token) gets a temporary signed URL, because <img>/<audio>/<video>
     * cannot send the token. Only for the signed-in owner's own messages. The expiry is rounded to the hour
     * so the URL stays the same between polls (12–13 hours valid).
     */
    private function studentFileUrl(): string
    {
        if (request()->is('api/*') && (int) auth('student')->id() === (int) $this->student_id && $this->student_id) {
            return \Illuminate\Support\Facades\URL::temporarySignedRoute(
                'api.v1.chat.file', now()->startOfHour()->addHours(13), ['message' => $this->id]
            );
        }

        return route('student.chat.file', $this->id);
    }

    /**
     * A message the admin sent from User messages, split so the subject can be shown in bold:
     * ['greeting' => 'Hello, Asha', 'subject' => …, 'text' => …]. Null for ordinary chat messages.
     */
    public function broadcastParts(): ?array
    {
        if (!$this->student_message_id) {
            return null;
        }
        $parts = explode("\n\n", $this->body, 3);
        // Older broadcasts had no greeting: "subject\n\nmessage"
        if (!str_starts_with($parts[0], 'Hello, ') || count($parts) < 2) {
            $parts = array_merge([''], explode("\n\n", $this->body, 2));
        }

        return ['greeting' => $parts[0], 'subject' => $parts[1] ?? '', 'text' => $parts[2] ?? ''];
    }

    /** Validation rules for one uploaded chat file. */
    public static function attachmentRules(): array
    {
        return ['file', 'max:' . self::ATTACHMENT_MAX_KB, 'mimes:' . implode(',', self::ATTACHMENT_TYPES)];
    }

    /** Saves an uploaded file for this user's chat and returns the columns to store with the message. */
    public static function storeAttachment(\Illuminate\Http\UploadedFile $file, int $studentId, bool $voice = false, ?int $duration = null): array
    {
        $mime = $file->getMimeType() ?: 'application/octet-stream';
        // An audio-only WebM/MP4/Ogg is often detected as video: trust the browser's "audio/…" for those
        $audioContainer = in_array($mime, ['video/webm', 'video/mp4', 'application/ogg', 'video/ogg'], true)
            && ($voice || str_starts_with((string) $file->getClientMimeType(), 'audio/'));
        $kind = match (true) {
            in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true) => 'image',
            $voice && (str_starts_with($mime, 'audio/') || $audioContainer) => 'voice',
            str_starts_with($mime, 'audio/') || $audioContainer => 'audio',
            in_array($mime, ['video/mp4', 'video/webm', 'video/quicktime'], true) => 'video',
            default => 'file',
        };
        if (in_array($kind, ['audio', 'voice'], true)) {
            $mime = match ($mime) {
                'video/webm' => 'audio/webm',
                'video/mp4', 'audio/x-m4a' => 'audio/mp4',
                'application/ogg', 'video/ogg' => 'audio/ogg',
                default => $mime,
            };
        }
        $name = \Illuminate\Support\Str::limit(preg_replace('/[\x00-\x1F\x7F\/\\\\]+/', '', $file->getClientOriginalName()) ?: 'file', 180, '');

        return [
            'attachment_path' => $file->store('chat/' . $studentId, 'local'),
            'attachment_name' => $name,
            'attachment_mime' => $mime,
            'attachment_size' => $file->getSize(),
            'attachment_kind' => $kind,
            'attachment_duration' => $kind === 'voice' && $duration !== null ? max(1, min(self::VOICE_MAX_SECONDS + 5, $duration)) : null,
        ];
    }

    public function hasAttachment(): bool
    {
        return $this->attachment_path !== null;
    }

    /** Photos, videos and PDFs open in the browser; other files download. */
    public function attachmentIsInline(): bool
    {
        return in_array($this->attachment_mime, self::INLINE_MIMES, true);
    }

    /** "Photo", "Video" or the file name: used when a message has no text. */
    public function attachmentLabel(): string
    {
        return match ($this->attachment_kind) {
            'image' => '📷 Photo',
            'video' => '🎬 Video',
            'voice' => '🎤 Voice message',
            'audio' => '🎵 ' . $this->attachment_name,
            default => '📎 ' . $this->attachment_name,
        };
    }

    /** The file, as the chat boxes show it; $url is the side's own download route. */
    public function attachmentArray(string $url): ?array
    {
        if (!$this->hasAttachment()) {
            return null;
        }

        return [
            'kind' => $this->attachment_kind,
            'name' => $this->attachment_name,
            'size' => self::humanSize((int) $this->attachment_size),
            'duration' => $this->attachment_duration,
            'url' => $url,
        ];
    }

    public static function humanSize(int $bytes): string
    {
        return match (true) {
            $bytes >= 1048576 => round($bytes / 1048576, 1) . ' MB',
            $bytes >= 1024 => round($bytes / 1024) . ' KB',
            default => $bytes . ' B',
        };
    }

    /** Plain text with its web links made clickable (opens in a new tab). Everything else is escaped. */
    public static function linkify(?string $text): \Illuminate\Support\HtmlString
    {
        $text = (string) $text;
        $out = '';
        $pos = 0;
        if (preg_match_all('~\b(?:https?://|www\.)[^\s<>"\']+~i', $text, $m, PREG_OFFSET_CAPTURE)) {
            foreach ($m[0] as [$url, $at]) {
                $url = rtrim($url, '.,;:!?)]}\'"');
                $out .= e(substr($text, $pos, $at - $pos));
                $href = preg_match('~^https?://~i', $url) ? $url : 'https://' . $url;
                $out .= '<a href="' . e($href) . '" target="_blank" rel="noopener noreferrer nofollow" class="chat-link">' . e($url) . '</a>';
                $pos = $at + strlen($url);
            }
        }

        return new \Illuminate\Support\HtmlString($out . e(substr($text, $pos)));
    }

    public static function rinpocheAvatarUrl(): string
    {
        return asset(self::RINPOCHE_AVATAR);
    }
}
