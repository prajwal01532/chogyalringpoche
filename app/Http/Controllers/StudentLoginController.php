<?php

namespace App\Http\Controllers;

use App\Mail\StudentSignInLink;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

/**
 * Password-free sign-in: users enter their email and get a signed link. Works for every account,
 * including buyers who never set a password. Password sign-in is in StudentAuthController.
 */
class StudentLoginController extends Controller
{
    /** GET /my-courses/sign-in */
    public function show(Request $request): View|RedirectResponse
    {
        if (Auth::guard('student')->check()) {
            $slug = $request->query('course');

            return is_string($slug) && Course::active()->where('slug', $slug)->exists()
                ? redirect()->route('courses.detail', $slug)
                : redirect()->route('student.courses');
        }

        return view('student.sign-in', ['course' => $request->query('course')]);
    }

    /** POST /my-courses/sign-in — always gives the same answer, so it never reveals who has bought what. */
    public function send(Request $request): RedirectResponse
    {
        // The sign-in page names this field "link_email" so its errors do not show under the password form.
        $field = $request->has('link_email') ? 'link_email' : 'email';
        $data = $request->validate([
            $field => ['required', 'email:rfc', 'max:255'],
            'course' => ['nullable', 'string', 'max:255'],
        ]);
        $data['email'] = $data[$field];

        $student = Student::findByEmail($data['email']);

        if ($student) {
            $course = filled($data['course'] ?? null) ? Course::where('slug', $data['course'])->first() : null;
            try {
                Mail::to($student->email)->send(new StudentSignInLink($student, $course, minutes: 30));
            } catch (Throwable $e) {
                Log::error('Could not send course sign-in email', ['student' => $student->id, 'error' => $e->getMessage()]);
            }
        }

        return back()->with('sign_in_sent', $data['email']);
    }

    /** GET /my-courses/sign-in/{student} — the signed link from the email. */
    public function verify(Request $request, Student $student): RedirectResponse
    {
        // The link proves the person reads this mailbox. If the account was never confirmed, a password on it
        // may have been set by someone else who registered this address, so it is removed (they can set a new one).
        if (!$student->hasVerifiedEmail()) {
            $student->forceFill(['email_verified_at' => now(), 'password' => null])->save();
        }

        StudentAuthController::signIn($request, $student);

        $slug = $request->query('course');
        if ($slug && Course::active()->where('slug', $slug)->exists()) {
            return redirect()->route('courses.detail', $slug);
        }

        return redirect()->route('courses.index'); // not straight to the dashboard
    }

    /** POST /my-courses/sign-out */
    public function signOut(Request $request): RedirectResponse
    {
        Auth::guard('student')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('courses.index');
    }
}
