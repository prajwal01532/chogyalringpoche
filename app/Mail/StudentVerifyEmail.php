<?php

namespace App\Mail;

use App\Models\Student;
use App\Support\Frontend;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\URL;

/** "Confirm your email" after registering. The link is valid for 3 days and signs the user in. */
class StudentVerifyEmail extends Mailable
{
    public string $url;

    public function __construct(public Student $student)
    {
        $this->url = Frontend::enabled()
            ? Frontend::url('/auth/link?u=' . urlencode(URL::temporarySignedRoute('api.v1.auth.verify-link', now()->addDays(3), ['student' => $student->id])))
            : URL::temporarySignedRoute('student.verify', now()->addDays(3), ['student' => $student->id]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Confirm your email · 确认您的邮箱');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.student-notice', with: [
            'heading' => 'Welcome',
            'lines' => [
                'Thank you for creating an account. Please confirm your email address to finish signing up.',
                '感谢您注册账户。请点击下方按钮确认您的邮箱。',
            ],
            'buttonUrl' => $this->url,
            'buttonLabel' => 'Confirm email · 确认邮箱',
            'footer' => 'This link works for 3 days. If you did not create an account, you can ignore this email.',
        ]);
    }
}
