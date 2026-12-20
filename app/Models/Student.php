<?php

namespace App\Models;

use App\Mail\StudentPasswordReset;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

/**
 * A website user: someone who registered and/or bought a course. Signs in through the "student" guard,
 * with a password (after verifying their email) or with an emailed link.
 * Kept apart from App\Models\User, which are site admins with access to the admin panel.
 */
class Student extends Authenticatable
{
    use HasApiTokens;

    protected $guarded = [];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'chat_cleared_at' => 'datetime',
        'password' => 'hashed',
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    private ?array $ownedCourseIds = null;

    public function purchases(): HasMany
    {
        return $this->hasMany(CoursePurchase::class);
    }

    /** Public URL of the user's profile picture, or null when they have none. */
    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar_path ? Storage::disk('public')->url($this->avatar_path) : null;
    }

    /** First letter of the name (or email), shown in a circle when there is no picture. */
    public function getInitialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->display_name, 0, 1));
    }

    /** The user's chat with Chogyal Rinpoche, oldest first. */
    public function chatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class)->orderBy('id');
    }

    /**
     * Deletes the whole chat with this user — for the admin and for the user — with its photos, voice
     * messages and files. The user's chat box notices chat_cleared_at changing and starts fresh.
     */
    public function clearChat(): int
    {
        $files = $this->chatMessages()->whereNotNull('attachment_path')->pluck('attachment_path')->all();

        $deleted = \Illuminate\Support\Facades\DB::transaction(function () {
            $count = $this->chatMessages()->delete();
            $this->forceFill(['chat_cleared_at' => now()])->save();

            return $count;
        });

        if ($files) {
            Storage::disk('local')->delete($files);
        }
        \App\Support\ChatTyping::admin($this->id, false);
        \App\Support\ChatTyping::student($this->id, false);

        return $deleted;
    }

    /** The chat as the user sees it: without the messages they removed for themselves. */
    public function visibleChatMessages(): HasMany
    {
        return $this->chatMessages()->visibleToStudent();
    }

    public function lessonCompletions(): HasMany
    {
        return $this->hasMany(LessonCompletion::class);
    }

    public function messages(): BelongsToMany
    {
        return $this->belongsToMany(StudentMessage::class, 'student_message_recipients')
            ->withPivot('id', 'read_at')
            ->withTimestamps()
            ->orderByDesc('student_messages.created_at');
    }

    /** Paid and not expired: the lessons are unlocked. */
    public function ownsCourse(int $courseId): bool
    {
        $this->ownedCourseIds ??= $this->purchases()->active()->pluck('course_id')->all();

        return in_array($courseId, $this->ownedCourseIds, true);
    }

    public function forgetOwnedCourses(): void
    {
        $this->ownedCourseIds = null;
    }

    /** Ids of the lessons of one course this student has marked complete. */
    public function completedLessonIds(int $courseId): Collection
    {
        return $this->lessonCompletions()
            ->whereHas('lesson', fn ($q) => $q->where('course_id', $courseId))
            ->pluck('course_lesson_id');
    }

    public function hasVerifiedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function markEmailVerified(): void
    {
        if (!$this->email_verified_at) {
            $this->forceFill(['email_verified_at' => now()])->save();
        }
    }

    public function unreadMessagesCount(): int
    {
        return $this->messages()->wherePivotNull('read_at')->count();
    }

    /** Called by the "students" password broker (forgot password). */
    public function sendPasswordResetNotification($token): void
    {
        Mail::to($this->email)->send(new StudentPasswordReset($this, $token));
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: strstr($this->email, '@', true);
    }

    public static function findByEmail(string $email): ?self
    {
        return static::where('email', self::normaliseEmail($email))->first();
    }

    public static function normaliseEmail(string $email): string
    {
        return strtolower(trim($email));
    }
}
