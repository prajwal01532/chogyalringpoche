<?php

namespace App\Mail;

use App\Models\Student;
use App\Support\Frontend;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** "Set a new password" link from the forgot-password page (valid 60 minutes). */
class StudentPasswordReset extends Mailable
{
    public string $url;

    public function __construct(public Student $student, string $token)
    {
        $this->url = Frontend::enabled()
            ? Frontend::url('/my-courses/reset-password/' . $token . '?email=' . urlencode($student->email))
            : route('student.password.reset', ['token' => $token, 'email' => $student->email]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Set your password · 设置密码');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.student-notice', with: [
            'heading' => 'Set your password',
            'lines' => [
                'Click the button below to choose a password for your account.',
                '点击下方按钮为您的账户设置密码。',
            ],
            'buttonUrl' => $this->url,
            'buttonLabel' => 'Set password · 设置密码',
            'footer' => 'This link works for 60 minutes. If you did not ask for it, you can ignore this email.',
        ]);
    }
}
