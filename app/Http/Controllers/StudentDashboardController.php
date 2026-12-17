<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CoursePurchase;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

/** The signed-in user's own pages: dashboard, messages, account settings. */
class StudentDashboardController extends Controller
{
    private function student(): Student
    {
        return Auth::guard('student')->user();
    }

    /** GET /my-courses — courses with progress and access left, coming-soon countdowns, messages, account. */
    public function dashboard(): View
    {
        $student = $this->student();

        // Latest purchase per course: active ones first, then expired / refunded ones (to renew)
        $purchases = $student->purchases()
            ->with(['course' => fn ($q) => $q->with('lessons')])
            ->orderByDesc('paid_at')
            ->get()
            ->filter(fn (CoursePurchase $p) => $p->course && $p->course->is_active)
            ->sortByDesc(fn (CoursePurchase $p) => $p->isActive())
            ->unique('course_id')
            ->values();

        // When the user last finished a lesson of each course: the most recent course comes first
        $lastActivity = DB::table('lesson_completions')
            ->join('course_lessons', 'course_lessons.id', '=', 'lesson_completions.course_lesson_id')
            ->where('lesson_completions.student_id', $student->id)
            ->groupBy('course_lessons.course_id')
            ->selectRaw('course_lessons.course_id, MAX(lesson_completions.created_at) as last_at')
            ->pluck('last_at', 'course_id');

        $active = $purchases->filter->isActive()
            ->sortByDesc(fn (CoursePurchase $p) => (string) ($lastActivity[$p->course_id] ?? $p->paid_at))
            ->values();
        $ended = $purchases->reject->isActive()->values();

        $progress = $active->mapWithKeys(fn (CoursePurchase $p) => [$p->course_id => $p->course->progressFor($student)]);

        // The course to continue: the most recent one not finished yet
        $continue = $active->first(fn (CoursePurchase $p) => $progress[$p->course_id]['percent'] < 100);

        // Learning progress: courses completed / in progress / not started
        $courseStatus = [
            'completed' => $progress->filter(fn ($p) => $p['total'] > 0 && $p['done'] === $p['total'])->count(),
            'in_progress' => $progress->filter(fn ($p) => $p['done'] > 0 && $p['done'] < $p['total'])->count(),
            'not_started' => $progress->filter(fn ($p) => $p['done'] === 0)->count(),
        ];

        // Courses to discover: on sale now and not owned
        $recommended = Course::active()->released()
            ->whereNotIn('id', $purchases->pluck('course_id'))
            ->latest('id')
            ->limit(3)
            ->get();

        $comingSoon = Course::active()
            ->whereNotNull('release_date')
            ->whereDate('release_date', '>', now()->toDateString())
            ->orderBy('release_date')
            ->get();


        return view('student.courses', [
            'student' => $student,
            'activePurchases' => $active,
            'endedPurchases' => $ended,
            'progress' => $progress,
            'continue' => $continue,
            'courseStatus' => $courseStatus,
            'recommended' => $recommended,
            'comingSoon' => $comingSoon,
            'unreadCount' => $student->chatMessages()->unreadByStudent()->count(),
        ]);
    }

    /** GET /my-courses/messages/{message} — read one message (marks it read). */
    public function message(int $message): View
    {
        $student = $this->student();
        $msg = $student->messages()->where('student_messages.id', $message)->firstOrFail();

        if (!$msg->pivot->read_at) {
            $student->messages()->updateExistingPivot($msg->id, ['read_at' => now()]);
        }
        $student->chatMessages()->where('student_message_id', $msg->id)->whereNull('read_at')->update(['read_at' => now()]);

        return view('student.message', ['student' => $student, 'msg' => $msg]);
    }

    /**
     * POST /my-courses/avatar — upload a new profile picture.
     * It is re-encoded as a 256×256 JPEG: small, square, and without the photo's metadata (GPS location…),
     * then stored on the public disk (storage/app/public/avatars), served through /storage.
     */
    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:8192', 'dimensions:min_width=32,min_height=32,max_width=10000,max_height=10000'],
        ]);

        try {
            $image = (new ImageManager(new Driver()))->decodePath($request->file('avatar')->getRealPath());
            $jpeg = (string) $image->cover(256, 256)->encode(new JpegEncoder(quality: 86));
        } catch (\Throwable $e) {
            report($e);

            return $this->toAccount()->withErrors(['avatar' => __('site.account.avatar_unreadable')]);
        }

        $student = $this->student();
        $path = 'avatars/' . $student->id . '-' . Str::random(16) . '.jpg';

        if (!Storage::disk('public')->put($path, $jpeg)) {
            return $this->toAccount()->withErrors(['avatar' => __('site.account.avatar_failed')]);
        }

        $old = $student->avatar_path;
        $student->forceFill(['avatar_path' => $path])->save();
        if ($old && $old !== $path) {
            Storage::disk('public')->delete($old);
        }

        return $this->toAccount()->with('account_notice', __('site.account.avatar_saved'));
    }

    /** POST /my-courses/avatar/remove — back to the initial in a circle. */
    public function removeAvatar(): RedirectResponse
    {
        $student = $this->student();
        if ($student->avatar_path) {
            Storage::disk('public')->delete($student->avatar_path);
            $student->forceFill(['avatar_path' => null])->save();
        }

        return $this->toAccount()->with('account_notice', __('site.account.avatar_removed'));
    }

    private function toAccount(): RedirectResponse
    {
        return redirect()->to(route('student.courses') . '#account');
    }

    /** POST /my-courses/account — change name and/or password. */
    public function updateAccount(Request $request): RedirectResponse
    {
        $student = $this->student();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'current_password' => [$student->password ? 'required_with:password' : 'nullable', 'nullable', 'string'],
            'password' => ['nullable', 'confirmed', PasswordRule::min(8)],
        ]);

        if (filled($data['password'] ?? null) && $student->password && !Hash::check((string) $data['current_password'], $student->password)) {
            return back()->withErrors(['current_password' => __('site.account.wrong_current_password')])->withFragment('account');
        }

        $student->name = $data['name'];
        if (filled($data['password'] ?? null)) {
            $student->password = $data['password'];
        }
        $student->save();

        return redirect()->to(route('student.courses') . '#account')->with('account_notice', __('site.account.saved'));
    }
}
