<?php

namespace App\Mail;

use App\Models\Course;
use App\Models\Student;
use App\Support\Frontend;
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

    /** The sign-in page named at the bottom of the email. */
    public string $signInPage;

    /** Direct download of the course PDF workbook, when the course has one. */
    public ?string $workbookUrl = null;

    public function __construct(public Student $student, public ?Course $course = null, int $minutes = 60 * 24 * 3)
    {
        $params = ['student' => $student->id];
        if ($course) {
            $params['course'] = $course->slug;
        }

        // With the React frontend, the email opens its /auth/link page, which hands the signed API link to the API.
        $this->url = Frontend::enabled()
            ? Frontend::url('/auth/link?u=' . urlencode(URL::temporarySignedRoute('api.v1.auth.signin-link', now()->addMinutes($minutes), $params)))
            : URL::temporarySignedRoute('student.sign-in.verify', now()->addMinutes($minutes), $params);
        $this->signInPage = Frontend::or('/my-courses/sign-in', route('student.sign-in'));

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
