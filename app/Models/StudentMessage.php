<?php

namespace App\Models;

use App\Mail\StudentMessageMail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/** A message an admin sent to selected students: shown in their chat with Rinpoche and (optionally) emailed. */
class StudentMessage extends Model
{
    protected $guarded = [];

    protected $casts = [
        'emailed' => 'boolean',
        'admin_deleted_at' => 'datetime',
    ];

    /**
     * Admin "delete": hides the message from the admin list only. Users keep it in their
     * inbox and chat, and it can be restored from the "Deleted" filter.
     */
    public function deleteForAdmin(): void
    {
        $this->forceFill(['admin_deleted_at' => now()])->save();
    }

    public function restoreForAdmin(): void
    {
        $this->forceFill(['admin_deleted_at' => null])->save();
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** "Hello, Asha" — how every copy of the message starts (chat, inbox page, email). */
    public static function greeting(Student $student): string
    {
        return 'Hello, ' . $student->display_name;
    }

    /** The full text one user receives: greeting, then the subject, then the message. */
    public function personalisedFor(Student $student): string
    {
        return trim(self::greeting($student) . "\n\n" . $this->subject . "\n\n" . $this->body);
    }

    public function recipients(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'student_message_recipients')
            ->withPivot('id', 'read_at')
            ->withTimestamps();
    }

    /**
     * Create the message for these students and queue one email each.
     * Emails go through the queue so a long list never times out the admin page
     * (on the live server a cron job runs the queue every minute).
     *
     * @param  iterable<Student>  $students
     */
    public static function send(iterable $students, string $subject, string $body, bool $email = true, ?User $sender = null): self
    {
        $students = collect($students)->unique('id')->values();

        $message = DB::transaction(function () use ($students, $subject, $body, $email, $sender) {
            $message = static::create([
                'subject' => $subject,
                'body' => $body,
                'emailed' => $email,
                'user_id' => $sender?->id,
            ]);
            $message->recipients()->attach($students->pluck('id')->all());

            // It also appears in each user's chat with Rinpoche, addressed to them by name:
            // "Hello, Asha" → subject (bold) → message
            $now = now();
            foreach ($students->chunk(500) as $chunk) {
                ChatMessage::insert($chunk->map(fn (Student $student) => [
                    'student_id' => $student->id,
                    'from_admin' => true,
                    'user_id' => $sender?->id,
                    'student_message_id' => $message->id,
                    'body' => $message->personalisedFor($student),
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->values()->all());
            }

            return $message;
        });

        if ($email) {
            foreach ($students as $student) {
                Mail::to($student->email)->queue(new StudentMessageMail($message, $student));
            }
        }

        return $message;
    }
}
