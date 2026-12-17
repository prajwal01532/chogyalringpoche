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
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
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

            // It also appears in each user's chat with Rinpoche
            $now = now();
            foreach ($students->pluck('id')->chunk(500) as $ids) {
                ChatMessage::insert($ids->map(fn ($id) => [
                    'student_id' => $id,
                    'from_admin' => true,
                    'user_id' => $sender?->id,
                    'student_message_id' => $message->id,
                    'body' => trim($subject . "\n\n" . $body),
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all());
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
