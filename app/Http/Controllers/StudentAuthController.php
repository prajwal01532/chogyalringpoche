<?php

namespace App\Http\Controllers;

use App\Mail\StudentVerifyEmail;
use App\Models\Student;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;
use Throwable;

/**
 * Website user accounts with a password: register, confirm email, sign in, forgot / reset password.
 * The emailed sign-in link (StudentLoginController) keeps working alongside.
 *
 * Safety rules:
 * - password sign-in needs a confirmed email, so nobody can register someone else's address and wait for
 *   their purchases to arrive in it;
 * - registering an address that already has an account never changes that account: its owner is emailed
 *   a "set your password" link instead;
 * - every answer looks the same whether or not an email is known.
 */
class StudentAuthController extends Controller
{
    /** Sign a student in (guard "student") and remember when. */
    public static function signIn(Request $request, Student $student, bool $remember = true): void
    {
        Auth::guard('student')->login($student, $remember);
        $request->session()->regenerate();
        $student->forceFill(['last_login_at' => now()])->save();
    }

    /** GET /my-courses/register */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::guard('student')->check()) {
            return redirect()->route('student.courses');
        }

        return view('student.register');
    }

    /** POST /my-courses/register */
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $email = Student::normaliseEmail($data['email']);
        $student = Student::findByEmail($email);

        try {
            if ($student) {
                // The address already has an account (e.g. created by a purchase): let its owner set the password.
                Password::broker('students')->sendResetLink(['email' => $email]);
            } else {
                $student = Student::create(['email' => $email, 'name' => $data['name'], 'password' => $data['password']]);
                Mail::to($email)->send(new StudentVerifyEmail($student));
            }
        } catch (Throwable $e) {
            Log::error('Could not send account email', ['email' => $email, 'error' => $e->getMessage()]);
        }

        $course = $request->input('course');

        return redirect()->route('student.sign-in', is_string($course) && $course !== '' ? ['course' => $course] : [])
            ->with('account_notice', __('site.account.check_email_register', ['email' => $email]));
    }

    /** GET /my-courses/verify/{student} — signed link from the "confirm your email" message. */
    public function verify(Request $request, Student $student): RedirectResponse
    {
        $student->markEmailVerified();
        self::signIn($request, $student);

        return redirect()->route('courses.index')->with('account_notice', __('site.account.email_confirmed'));
    }

    /** POST /my-courses/login — email + password. */
    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $student = Student::findByEmail($data['email']);
        $valid = $student && $student->password && Auth::guard('student')->getProvider()->validateCredentials($student, ['password' => $data['password']]);

        if (!$valid) {
            return back()->withInput($request->only('email'))
                ->withErrors(['password' => __('site.account.wrong_password')]);
        }

        // No email confirmation needed to sign in: a correct email + password is enough.
        self::signIn($request, $student, remember: $request->boolean('remember', true));

        $slug = $request->input('course');

        return $slug && \App\Models\Course::active()->where('slug', $slug)->exists()
            ? redirect()->route('courses.detail', $slug)
            : redirect()->intended(route('courses.index')); // not straight to the dashboard
    }

    /** GET /my-courses/forgot-password */
    public function showForgot(): View
    {
        return view('student.forgot-password');
    }

    /** POST /my-courses/forgot-password — same answer for every address. */
    public function sendReset(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email:rfc', 'max:255']]);

        try {
            Password::broker('students')->sendResetLink(['email' => Student::normaliseEmail($data['email'])]);
        } catch (Throwable $e) {
            Log::error('Could not send password reset', ['error' => $e->getMessage()]);
        }

        return back()->with('account_notice', __('site.account.reset_sent', ['email' => $data['email']]));
    }

    /** GET /my-courses/reset-password/{token}?email=… */
    public function showReset(Request $request, string $token): View
    {
        return view('student.reset-password', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    /** POST /my-courses/reset-password */
    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email:rfc'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $resetStudent = null;
        $status = Password::broker('students')->reset(
            ['email' => Student::normaliseEmail($data['email'])] + $data,
            function (Student $student, string $password) use (&$resetStudent) {
                // The link came by email, so the address is confirmed too.
                $student->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                    'email_verified_at' => $student->email_verified_at ?? now(),
                ])->save();
                event(new PasswordReset($student));
                $resetStudent = $student;
            }
        );

        if ($status !== Password::PASSWORD_RESET || !$resetStudent) {
            return back()->withInput($request->only('email'))->withErrors(['email' => __('site.account.reset_invalid')]);
        }

        self::signIn($request, $resetStudent);

        return redirect()->route('courses.index')->with('account_notice', __('site.account.password_set'));
    }
}
