<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Mail\StudentSignInLink;
use App\Mail\StudentVerifyEmail;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Throwable;

/**
 * JSON twin of StudentAuthController + StudentLoginController for the React frontend.
 * Same validation, same anti-enumeration answers, same rules; signing in returns a Sanctum token
 * instead of starting a session. "redirect" values are frontend paths.
 */
class StudentAuthApiController extends Controller
{
    /** The website user as every React page sees it (lib/auth.jsx). */
    public static function studentJson(Student $student): array
    {
        return [
            'id' => $student->id,
            'name' => $student->name,
            'display_name' => $student->display_name,
            'email' => $student->email,
            'initial' => $student->initial,
            'avatar_url' => $student->avatar_url ? url($student->avatar_url) : null,
            'has_password' => (bool) $student->password,
            'email_verified' => $student->hasVerifiedEmail(),
            'created_at' => $student->created_at?->toIso8601String(),
            'unread' => $student->chatMessages()->unreadByStudent()->count(),
        ];
    }

    /** Like StudentAuthController::signIn(): remember when, and hand out a token. */
    private function issue(Student $student, ?string $redirect = null, array $extra = []): JsonResponse
    {
        $student->forceFill(['last_login_at' => now()])->save();
        $token = $student->createToken('spa')->plainTextToken;

        return response()->json(array_merge([
            'token' => $token,
            'student' => self::studentJson($student->fresh()),
            'redirect' => $redirect ?? '/courses',
        ], $extra));
    }

    private function courseRedirect(mixed $slug): ?string
    {
        return is_string($slug) && $slug !== '' && Course::active()->where('slug', $slug)->exists()
            ? '/courses/' . $slug
            : null;
    }

    /** POST /api/v1/auth/register — see StudentAuthController::register. */
    public function register(Request $request): JsonResponse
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

        return response()->json(['message' => __('site.account.check_email_register', ['email' => $email])]);
    }

    /** POST /api/v1/auth/login — email + password. */
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $student = Student::findByEmail($data['email']);
        $valid = $student && $student->password && Auth::guard('student')->getProvider()->validateCredentials($student, ['password' => $data['password']]);

        if (!$valid) {
            return response()->json([
                'message' => __('site.account.wrong_password'),
                'errors' => ['password' => [__('site.account.wrong_password')]],
            ], 422);
        }

        $course = $this->courseRedirect($request->input('course'));

        // No course: the web site goes to the "intended" page, else the catalogue; the frontend keeps the intended page.
        return $this->issue($student, $course, ['intended' => $course === null]);
    }

    /** POST /api/v1/auth/magic-link — always the same answer (see StudentLoginController::send). */
    public function sendLink(Request $request): JsonResponse
    {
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

        return response()->json(['sign_in_sent' => $data['email']]);
    }

    /**
     * POST /api/v1/auth/link {url} — an emailed signed link (api.v1.auth.signin-link / verify-link).
     * The signature is checked on the given URL exactly like the "signed" middleware would.
     */
    public function consumeLink(Request $request): JsonResponse
    {
        $data = $request->validate(['url' => ['required', 'string', 'max:2048']]);

        $linkRequest = Request::create($data['url'], 'GET');
        $path = '/' . ltrim($linkRequest->path(), '/');

        if (!preg_match('#^/api/v1/auth/(signin|verify)-link/(\d+)$#', $path, $m) || !URL::hasValidSignature($linkRequest)) {
            return response()->json(['message' => 'Invalid signature.'], 403);
        }

        $student = Student::find((int) $m[2]);
        if (!$student) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        return $m[1] === 'signin'
            ? $this->doSignInLink($student, $linkRequest->query('course'))
            : $this->doVerifyLink($student);
    }

    /** GET /api/v1/auth/signin-link/{student} (signed). */
    public function signInLink(Request $request, Student $student): JsonResponse
    {
        return $this->doSignInLink($student, $request->query('course'));
    }

    /** GET /api/v1/auth/verify-link/{student} (signed). */
    public function verifyLink(Student $student): JsonResponse
    {
        return $this->doVerifyLink($student);
    }

    /** See StudentLoginController::verify. */
    private function doSignInLink(Student $student, mixed $slug): JsonResponse
    {
        // The link proves the person reads this mailbox. If the account was never confirmed, a password on it
        // may have been set by someone else who registered this address, so it is removed (they can set a new one).
        if (!$student->hasVerifiedEmail()) {
            $student->forceFill(['email_verified_at' => now(), 'password' => null])->save();
        }

        return $this->issue($student, $this->courseRedirect($slug));
    }

    /** See StudentAuthController::verify. */
    private function doVerifyLink(Student $student): JsonResponse
    {
        $student->markEmailVerified();

        return $this->issue($student, '/courses', ['account_notice' => __('site.account.email_confirmed')]);
    }

    /** POST /api/v1/auth/forgot-password — same answer for every address. */
    public function sendReset(Request $request): JsonResponse
    {
        $data = $request->validate(['email' => ['required', 'email:rfc', 'max:255']]);

        try {
            Password::broker('students')->sendResetLink(['email' => Student::normaliseEmail($data['email'])]);
        } catch (Throwable $e) {
            Log::error('Could not send password reset', ['error' => $e->getMessage()]);
        }

        return response()->json(['message' => __('site.account.reset_sent', ['email' => $data['email']])]);
    }

    /** POST /api/v1/auth/reset-password */
    public function reset(Request $request): JsonResponse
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
            return response()->json([
                'message' => __('site.account.reset_invalid'),
                'errors' => ['email' => [__('site.account.reset_invalid')]],
            ], 422);
        }

        return $this->issue($resetStudent, '/courses', ['account_notice' => __('site.account.password_set')]);
    }

    /** POST /api/v1/auth/logout — forgets this device's token. */
    public function logout(Request $request): JsonResponse
    {
        $request->user('sanctum')?->currentAccessToken()?->delete();

        return response()->json(['ok' => true]);
    }

    /** GET /api/v1/auth/me */
    public function me(): JsonResponse
    {
        return response()->json(['student' => self::studentJson(Auth::guard('student')->user())]);
    }
}
