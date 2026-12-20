<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseLesson;
use App\Services\Dodo\DodoPayments;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

/**
 * Course catalogue and course page for the React frontend: the same logic as App\Livewire\Courses and
 * App\Livewire\CourseDetail. Locked lesson video links are never sent (embed_url only for unlocked lessons).
 * There is no admin session on the API, so the admin preview ($user in CourseDetail) is always off here.
 */
class CourseController extends Controller
{
    /** GET /api/v1/courses?search=&category= */
    public function index(Request $request): JsonResponse
    {
        $activeCategory = (string) $request->query('category', 'all') ?: 'all';
        $search = (string) $request->query('search', '');

        $query = Course::active();

        if ($activeCategory !== 'all') {
            $query->where('category', $activeCategory);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('excerpt', 'like', '%' . $search . '%')
                    ->orWhere('content', 'like', '%' . $search . '%');
            });
        }

        // Open courses first; "coming soon" courses after them, the next one to open first
        $courses = $query->withCount('lessons as lesson_rows')->ordered()->get()
            ->sortBy(fn (Course $c) => $c->isReleased() ? '0' : '1-' . $c->release_date->format('Ymd'))
            ->values();

        // Featured courses lead the grid
        $courses = $courses->sortBy(fn (Course $c) => $c->is_featured && $c->isReleased() ? 0 : 1)->values();

        $categories = Course::active()
            ->select('category')
            ->selectRaw('count(*) as count')
            ->groupBy('category')
            ->get();

        $student = Auth::guard('student')->user();

        return response()->json([
            'active_category' => $activeCategory,
            'categories' => $categories->map(fn ($cat) => [
                'category' => $cat->category,
                'count' => (int) $cat->count,
            ])->values(),
            'courses' => $courses->map(function (Course $course) use ($student) {
                $lessonCount = (int) ($course->lesson_rows ?: $course->lessons_count);

                return [
                    'id' => $course->id,
                    'slug' => $course->slug,
                    'title' => $course->title,
                    'excerpt' => $course->excerpt,
                    'category' => $course->category,
                    'image_url' => $course->image_url,
                    'released' => $course->isReleased(),
                    'release_label' => $course->release_label,
                    // Cards only link inside: Continue (owned) or View Course
                    'state' => $student?->ownsCourse($course->id) ? 'owned' : 'view',
                    'lessons_label' => $lessonCount > 0 ? trans_choice('site.courses_page.lessons_count', $lessonCount, ['count' => $lessonCount]) : null,
                    'duration' => $course->duration ?: null,
                    'level_label' => $course->level ? $course->level_label : null,
                    'language_label' => $course->language ? $course->language_label : null,
                    'access_label' => $course->access_label,
                    'workbook_label' => $course->workbook_label ?: null,
                    'price_label' => $course->price_label,
                ];
            })->values(),
        ]);
    }

    /** GET /api/v1/courses/{slug} */
    public function show(string $slug): JsonResponse
    {
        $course = Course::active()->where('slug', $slug)->firstOrFail();

        $related = Course::active()
            ->where('id', '!=', $course->id)
            ->where('category', $course->category)
            ->ordered()
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $more = Course::active()
                ->where('id', '!=', $course->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->ordered()
                ->take(3 - $related->count())
                ->get();
            $related = $related->concat($more);
        }

        $student = Auth::guard('student')->user();
        $user = null; // no admin preview on the API
        $lessons = $course->lessons()->get();
        $zh = app()->getLocale() === 'zh';

        $ownsCourse = $student?->ownsCourse($course->id) ?? false;
        $progress = $ownsCourse ? self::progress($course, $lessons, $student) : null;
        $endedPurchase = !$ownsCourse && $student
            ? $student->purchases()->where('course_id', $course->id)->latest('paid_at')->first()
            : null;
        $hasWorkbook = $course->hasWorkbook();
        $canDownloadWorkbook = $hasWorkbook && ($user !== null || $ownsCourse);
        $workbookLocked = $hasWorkbook && $user === null && !$ownsCourse;

        // Start on the first free lesson when the course has no intro video (CourseDetail::mount)
        $initialLessonId = $course->youtube_id ? null : $lessons->firstWhere('is_free', true)?->id;

        $details = array_filter([
            __('site.courses_page.instructor_label') => $course->instructor,
            __('site.courses_page.starts_label') => $course->start_label,
            __('site.courses_page.ends_label') => $course->end_date ? ($zh ? $course->end_date->format('Y年m月d日') : $course->end_date->format('M d, Y')) : null,
            __('site.courses_page.duration_label') => $course->duration,
            __('site.courses_page.lessons_label') => $lessons->count() ?: $course->lessons_count,
            __('site.courses_page.schedule_label') => $course->schedule,
            __('site.courses_page.format_label') => $course->format_label,
            __('site.courses_page.location_label') => in_array($course->format, ['in_person', 'hybrid']) ? $course->location : null,
            __('site.courses_page.level_label') => $course->level_label,
            __('site.courses_page.language_label') => $course->language_label,
        ], fn ($v) => $v !== null && $v !== '');

        $lessonTotal = $lessons->count() ?: (int) $course->lessons_count;
        $included = array_values(array_filter([
            $lessonTotal ? trans_choice('site.courses_page.included_lessons', $lessonTotal, ['count' => $lessonTotal]) . ($course->duration ? ' · ' . $course->duration : '') : null,
            $course->workbook_label ? __('site.courses_page.included_workbook', ['label' => $course->workbook_label]) . ($workbookLocked ? ' 🔒' : '') : null,
            __('site.courses_page.included_access') . ' · ' . $course->access_label,
        ]));

        return response()->json([
            'meta' => [
                'title' => $course->title,
                'description' => $course->excerpt ?? $course->title,
            ],
            'course' => [
                'id' => $course->id,
                'slug' => $course->slug,
                'title' => $course->title,
                'excerpt' => $course->excerpt,
                'content' => $course->content,
                'category' => $course->category,
                'format_label' => $course->format_label,
                'level_label' => $course->level_label,
                'youtube_id' => $course->youtube_id,
                'has_image' => (bool) $course->image_path,
                'image_url' => $course->image_url,
                'price_label' => $course->price_label,
                'release_label' => $course->release_label,
                'access_label' => $course->access_label,
                'enrollment_url' => $course->enrollment_url ?: null,
            ],
            'lessons' => $lessons->values()->map(function (CourseLesson $lesson) use ($user, $student) {
                $unlocked = $lesson->isUnlockedFor($user, $student);

                return [
                    'id' => $lesson->id,
                    'title' => $lesson->title,
                    'duration' => $lesson->duration ?: null,
                    'is_free' => (bool) $lesson->is_free,
                    'unlocked' => $unlocked,
                    // Only an unlocked lesson's video ever reaches the browser
                    'embed_url' => $unlocked ? $lesson->embed_url : null,
                    'description' => $unlocked ? ($lesson->description ?: null) : null,
                ];
            }),
            'lessons_summary' => $lessons->isNotEmpty()
                ? trans_choice('site.courses_page.lessons_summary', $lessons->count(), ['count' => $lessons->count(), 'free' => $lessons->where('is_free', true)->count()])
                : null,
            'initial_lesson_id' => $initialLessonId,
            'signed_in' => $student !== null,
            'owns_course' => $ownsCourse,
            'can_buy' => DodoPayments::canSell($course),
            'is_released' => $course->isReleased(),
            'progress' => $progress,
            'ended_notice' => $endedPurchase && $endedPurchase->isExpired()
                ? __('site.account.access_ended_notice', ['date' => $zh ? $endedPurchase->expires_at->format('Y年m月d日') : $endedPurchase->expires_at->format('M d, Y')])
                : null,
            'can_download_workbook' => $canDownloadWorkbook,
            'workbook_locked' => $workbookLocked,
            'included' => $included,
            'details' => collect($details)->map(fn ($value, $label) => ['label' => (string) $label, 'value' => (string) $value])->values(),
            'related' => $related->map(fn (Course $rel) => [
                'slug' => $rel->slug,
                'title' => $rel->title,
                'category' => $rel->category,
                'has_image' => (bool) $rel->image_path,
                'image_url' => $rel->image_url,
                'start_label' => $rel->start_label,
            ])->values(),
        ]);
    }

    /**
     * POST /api/v1/courses/{slug}/lessons/{lesson}/complete — CourseDetail::toggleComplete.
     * Returns the new progress and, when the lesson was just completed, the next lesson to play.
     */
    public function toggleComplete(string $slug, int $lesson): JsonResponse
    {
        $course = Course::active()->where('slug', $slug)->firstOrFail();
        $student = Auth::guard('student')->user();
        $lessonModel = $course->lessons()->whereKey($lesson)->first();

        if (!$student || !$lessonModel || !$student->ownsCourse($course->id)) {
            abort(403);
        }

        $nextId = null;
        $done = $student->lessonCompletions()->where('course_lesson_id', $lessonModel->id);
        if ($done->exists()) {
            $done->delete();
            $completed = false;
        } else {
            $student->lessonCompletions()->create(['course_lesson_id' => $lessonModel->id]);
            $completed = true;

            // Move on to the next lesson
            $next = $course->lessons()->get()->skipUntil(fn ($l) => $l->id === $lessonModel->id)->skip(1)->first();
            $nextId = $next?->id;
        }

        $lessons = $course->lessons()->get();

        return response()->json([
            'completed' => $completed,
            'next_lesson_id' => $nextId,
            'progress' => self::progress($course, $lessons, $student),
        ]);
    }

    /**
     * GET /api/v1/courses/{slug}/workbook-link — a short-lived signed link to the existing download route
     * (CourseWorkbookController::download accepts ?student= with a valid signature), so the browser can
     * download the PDF without a session cookie.
     */
    public function workbookLink(string $slug): JsonResponse
    {
        $course = Course::active()->where('slug', $slug)->firstOrFail();
        $student = Auth::guard('student')->user();

        if (!$course->hasWorkbook()) {
            abort(404);
        }
        if (!$student || !$student->ownsCourse($course->id)) {
            abort(403);
        }

        return response()->json([
            'url' => URL::temporarySignedRoute('courses.workbook', now()->addMinutes(10), [
                'slug' => $course->slug,
                'student' => $student->id,
            ]),
        ]);
    }

    /** GET /api/v1/c/{keyword} — CourseWorkbookController::short; slug null = go to the catalogue. */
    public function short(string $keyword): JsonResponse
    {
        $course = Course::active()
            ->where('social_keyword', strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $keyword)))
            ->first();

        return response()->json(['slug' => $course?->slug]);
    }

    private static function progress(Course $course, $lessons, $student): array
    {
        $p = (clone $course)->setRelation('lessons', $lessons)->progressFor($student);

        return [
            'total' => $p['total'],
            'done' => $p['done'],
            'percent' => $p['percent'],
            'time_left' => $p['time_left'],
            'completed_ids' => $p['completed_ids']->map(fn ($id) => (int) $id)->values(),
        ];
    }
}
