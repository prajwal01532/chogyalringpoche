<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\CourseWorkbookController;
use App\Models\Course;
use App\Models\CoursePurchase;
use App\Models\Student;
use App\Models\StudentMessage;
use App\Support\BrowserTimezone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;

/**
 * JSON twin of StudentDashboardController for the React dashboard (/my-courses): everything
 * student/courses.blade.php computes, with labels and dates ready to show.
 */
class StudentDashboardApiController extends Controller
{
    private function student(): Student
    {
        return Auth::guard('student')->user();
    }

    /** Same as the $date closure in student/courses.blade.php, shown in the reader's time zone. */
    private function date(Carbon $d): string
    {
        $d = $d->copy()->timezone(BrowserTimezone::get());

        return app()->getLocale() === 'zh' ? $d->format('Y年m月d日') : $d->format('M d, Y');
    }

    /** GET /api/v1/me/dashboard */
    public function dashboard(): JsonResponse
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

        $continue = $active->first(fn (CoursePurchase $p) => $progress[$p->course_id]['percent'] < 100);

        $courseStatus = [
            'completed' => $progress->filter(fn ($p) => $p['total'] > 0 && $p['done'] === $p['total'])->count(),
            'in_progress' => $progress->filter(fn ($p) => $p['done'] > 0 && $p['done'] < $p['total'])->count(),
            'not_started' => $progress->filter(fn ($p) => $p['done'] === 0)->count(),
        ];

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

        // The @php block at the top of the view
        $lessonsDone = $progress->sum('done');
        $lessonsTotal = $progress->sum('total');
        $overall = $lessonsTotal ? (int) round($lessonsDone / $lessonsTotal * 100) : 0;
        $timeLeft = Course::formatSeconds($progress->sum('seconds_left'));
        $circ = 2 * M_PI * 72;

        return response()->json([
            'student' => StudentAuthApiController::studentJson($student),
            'member_since' => __('site.dashboard.member_since', ['date' => $this->date($student->created_at)]),
            'has_avatar' => (bool) $student->avatar_path,
            'stats' => [
                'courses' => $active->count(),
                'lessons_done' => $lessonsDone . ' / ' . $lessonsTotal,
                'time_left' => $timeLeft ?: '—',
                'unread' => $student->chatMessages()->unreadByStudent()->count(),
            ],
            'overall' => $overall,
            'overall_label' => __('site.dashboard.overall', ['percent' => $overall]),
            'ring' => [
                'circ' => (string) round($circ, 2),
                'offset' => (string) round($circ * (1 - $overall / 100), 2),
            ],
            'time_left' => $timeLeft,
            'course_status' => $courseStatus,
            'continue' => $continue ? ['title' => $continue->course->title, 'slug' => $continue->course->slug] : null,
            'active' => $active->map(fn (CoursePurchase $p) => $this->card($p, $progress[$p->course_id], $student))->values(),
            'ended' => $ended->map(fn (CoursePurchase $p) => [
                'title' => $p->course->title,
                'slug' => $p->course->slug,
                'status' => $p->isExpired() ? __('site.account.expired_on', ['date' => $this->date($p->expires_at)]) : __('site.account.not_active'),
            ])->values(),
            'recommended' => $recommended->map(fn (Course $r) => [
                'slug' => $r->slug,
                'title' => $r->title,
                'image_url' => $r->image_url ? url($r->image_url) : null,
                'category' => $r->category,
                'price_label' => $r->price_label,
            ])->values(),
            'coming_soon' => $comingSoon->map(function (Course $soon) {
                $days = (int) now()->startOfDay()->diffInDays($soon->release_date->copy()->startOfDay());

                return [
                    'slug' => $soon->slug,
                    'title' => $soon->title,
                    'days' => $days,
                    'opens_in' => trans_choice('site.dashboard.opens_in', $days, ['days' => $days]),
                    'release_label' => $soon->release_label,
                ];
            })->values(),
        ]);
    }

    /** One owned course as student/partials/course-card.blade.php shows it. */
    private function card(CoursePurchase $purchase, array $p, Student $student): array
    {
        $c = $purchase->course;
        $daysLeft = $purchase->days_left;

        return [
            'slug' => $c->slug,
            'title' => $c->title,
            'image_url' => $c->image_url ? url($c->image_url) : null,
            'category' => $c->category,
            'level' => (bool) $c->level,
            'level_label' => $c->level ? $c->level_label : null,
            'lessons_count' => trans_choice('site.courses_page.lessons_count', $p['total'], ['count' => $p['total']]),
            'total' => $p['total'],
            'done' => $p['done'],
            'percent' => $p['percent'],
            'time_left' => $p['time_left'],
            'lifetime' => $purchase->expires_at === null,
            'days_left' => $daysLeft,
            'access_days_left' => $daysLeft !== null ? trans_choice('site.account.access_days_left', $daysLeft, ['days' => $daysLeft]) : null,
            'access_until' => $purchase->expires_at ? __('site.account.access_until', ['date' => $this->date($purchase->expires_at)]) : null,
            'has_workbook' => $c->hasWorkbook(),
            // Signed download link (the web route needs a session; this one names the student, valid 7 days)
            'workbook_url' => $c->hasWorkbook() ? CourseWorkbookController::signedUrlFor($c, $student) : null,
        ];
    }

    /** GET /api/v1/me/messages/{message} — read one message (marks it read). */
    public function message(int $message): JsonResponse
    {
        $student = $this->student();
        $msg = $student->messages()->where('student_messages.id', $message)->firstOrFail();

        if (!$msg->pivot->read_at) {
            $student->messages()->updateExistingPivot($msg->id, ['read_at' => now()]);
        }
        $student->chatMessages()->where('student_message_id', $msg->id)->whereNull('read_at')->update(['read_at' => now()]);

        $sentAt = $msg->created_at->copy()->timezone(BrowserTimezone::get());

        return response()->json([
            'id' => $msg->id,
            'subject' => $msg->subject,
            'body_html' => nl2br(e($msg->body)),
            'created_at' => $msg->created_at->toIso8601String(),
            'sent_at' => app()->getLocale() === 'zh' ? $sentAt->format('Y年m月d日 H:i') : $sentAt->format('M d, Y · g:i A'),
            'greeting' => StudentMessage::greeting($student),
            'student' => StudentAuthApiController::studentJson($student),
        ]);
    }

    /** POST /api/v1/me/avatar — see StudentDashboardController::updateAvatar. */
    public function updateAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:8192', 'dimensions:min_width=32,min_height=32,max_width=10000,max_height=10000'],
        ]);

        try {
            $image = (new ImageManager(new Driver()))->decodePath($request->file('avatar')->getRealPath());
            $jpeg = (string) $image->cover(256, 256)->encode(new JpegEncoder(quality: 86));
        } catch (\Throwable $e) {
            report($e);

            return $this->error('avatar', __('site.account.avatar_unreadable'));
        }

        $student = $this->student();
        $path = 'avatars/' . $student->id . '-' . Str::random(16) . '.jpg';

        if (!Storage::disk('public')->put($path, $jpeg)) {
            return $this->error('avatar', __('site.account.avatar_failed'));
        }

        $old = $student->avatar_path;
        $student->forceFill(['avatar_path' => $path])->save();
        if ($old && $old !== $path) {
            Storage::disk('public')->delete($old);
        }

        return $this->saved($student, __('site.account.avatar_saved'));
    }

    /** POST /api/v1/me/avatar/remove */
    public function removeAvatar(): JsonResponse
    {
        $student = $this->student();
        if ($student->avatar_path) {
            Storage::disk('public')->delete($student->avatar_path);
            $student->forceFill(['avatar_path' => null])->save();
        }

        return $this->saved($student, __('site.account.avatar_removed'));
    }

    /** POST /api/v1/me/account — change name and/or password. */
    public function updateAccount(Request $request): JsonResponse
    {
        $student = $this->student();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'current_password' => [$student->password ? 'required_with:password' : 'nullable', 'nullable', 'string'],
            'password' => ['nullable', 'confirmed', PasswordRule::min(8)],
        ]);

        if (filled($data['password'] ?? null) && $student->password && !Hash::check((string) $data['current_password'], $student->password)) {
            return $this->error('current_password', __('site.account.wrong_current_password'));
        }

        $student->name = $data['name'];
        if (filled($data['password'] ?? null)) {
            $student->password = $data['password'];
        }
        $student->save();

        return $this->saved($student, __('site.account.saved'));
    }

    private function saved(Student $student, string $notice): JsonResponse
    {
        return response()->json(['account_notice' => $notice, 'student' => StudentAuthApiController::studentJson($student->fresh())]);
    }

    private function error(string $field, string $message): JsonResponse
    {
        return response()->json(['message' => $message, 'errors' => [$field => [$message]]], 422);
    }
}
