<?php

namespace App\Mail;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\URL;

/**
 * Email with a one-click sign-in link. Sent after a purchase (link valid 3 days) and when a
 * student asks for one on the sign-in page (valid 30 minutes).
 */
class StudentSignInLink extends Mailable
{
    public string $url;

    /** Direct download of the course PDF workbook, when the course has one. */
    public ?string $workbookUrl = null;

    public function __construct(public Student $student, public ?Course $course = null, int $minutes = 60 * 24 * 3)
    {
        $params = ['student' => $student->id];
        if ($course) {
            $params['course'] = $course->slug;
        }

        $this->url = URL::temporarySignedRoute('student.sign-in.verify', now()->addMinutes($minutes), $params);

        if ($course && $course->hasWorkbook() && $student->ownsCourse($course->id)) {
            $this->workbookUrl = \App\Http\Controllers\CourseWorkbookController::signedUrlFor($course, $student);
        }
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->course
                ? 'Your course: ' . $this->course->title
                : 'Sign in to your courses',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.student-sign-in');
    }
}
