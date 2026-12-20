<?php

namespace App\Mail;

use App\Models\Student;
use App\Models\StudentMessage;
use App\Support\Frontend;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** A message from the admin to one user. Queued (see StudentMessage::send). */
class StudentMessageMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public StudentMessage $studentMessage, public Student $student)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->studentMessage->subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.student-notice', with: [
            'heading' => $this->studentMessage->subject,
            'hideHeading' => true, // the subject goes under the greeting instead
            'greeting' => StudentMessage::greeting($this->student),
            'title' => $this->studentMessage->subject,
            'body' => $this->studentMessage->body,
            'buttonUrl' => Frontend::or('/my-courses', route('student.courses')),
            'buttonLabel' => 'Open my dashboard · 我的主页',
            'footer' => 'You receive this because you have an account on chogyalrinpoche.com.',
        ]);
    }
}
