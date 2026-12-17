<?php

namespace App\Services\SiteSync;

use App\Models\BlogPost;
use App\Models\Course;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Sends blog post and course changes made in the local admin to the live site.
 *
 * Local .env:      SYNC_REMOTE_URL=https://www.chogyalrinpoche.com  + SYNC_TOKEN=<same secret>
 * Production .env: SYNC_TOKEN=<same secret>  (no SYNC_REMOTE_URL, so production never sends)
 *
 * Records are matched between the two sites by slug. Lessons travel with their course.
 */
class SiteSync
{
    public const TYPES = [
        'blog-posts' => [
            'model' => BlogPost::class,
            'image_dir' => 'blog',
            'fields' => [
                'title', 'slug', 'category', 'author', 'image_path', 'excerpt', 'content',
                'reading_time', 'is_featured', 'published_at', 'is_active',
            ],
        ],
        'courses' => [
            'model' => Course::class,
            'image_dir' => 'courses',
            'fields' => [
                'title', 'slug', 'category', 'level', 'instructor', 'language', 'image_path', 'excerpt',
                'intro_video_url', 'content', 'format', 'duration', 'lessons_count', 'start_date', 'end_date',
                'schedule', 'location', 'price', 'currency', 'enrollment_url', 'is_featured', 'is_active',
                'workbook_path', 'workbook_label', 'release_date', 'social_keyword', 'access_days',
            ],
        ],
    ];

    public const LESSON_FIELDS = ['title', 'description', 'video_url', 'duration', 'is_free', 'sort_order'];

    /** Courses changed in this request: course id => slug it had on the live site before the change. */
    private static array $pendingCourses = [];

    /** Messages of failed pushes in this request, shown to the admin. */
    private static array $errors = [];

    /** Is this copy of the site set up to send changes? (local only) */
    public static function sends(): bool
    {
        return filled(config('services.site_sync.remote_url')) && filled(config('services.site_sync.token'));
    }

    /** Automatic sending happens only for admin actions in the browser, never for seeders, migrations or tests. */
    public static function sendsAutomatically(): bool
    {
        return self::sends() && ! app()->runningInConsole();
    }

    public static function typeOf(Model $model): string
    {
        foreach (self::TYPES as $type => $def) {
            if ($model instanceof $def['model']) {
                return $type;
            }
        }

        throw new \InvalidArgumentException('Model is not synced: ' . $model::class);
    }

    // ----- queueing for courses (lessons are saved after the course, so send once at the end) -----

    public static function markCourse(Course $course, ?string $slugBefore): void
    {
        if (! array_key_exists($course->getKey(), self::$pendingCourses)) {
            self::$pendingCourses[$course->getKey()] = $slugBefore;
        }
    }

    public static function markCourseId(?int $courseId): void
    {
        if ($courseId && ! array_key_exists($courseId, self::$pendingCourses)) {
            self::$pendingCourses[$courseId] = null;
        }
    }

    public static function forgetCourse(int $courseId): void
    {
        unset(self::$pendingCourses[$courseId]);
    }

    /** Send all courses changed in this request. Returns true when everything was sent. */
    public static function flush(): bool
    {
        $pending = self::$pendingCourses;
        self::$pendingCourses = [];

        $ok = true;
        foreach ($pending as $id => $slugBefore) {
            $course = Course::find($id);
            if ($course) {
                $ok = self::push($course, $slugBefore) && $ok;
            }
        }

        return $ok;
    }

    /** Errors collected in this request (and cleared). */
    public static function takeErrors(): array
    {
        $errors = self::$errors;
        self::$errors = [];

        return $errors;
    }

    // ----- sending -----

    /** Create or update the record on the live site. */
    public static function push(Model $model, ?string $slugBefore = null): bool
    {
        $type = self::typeOf($model);
        // Reload so database defaults (author, reading_time, ...) are included
        $model = $model->fresh() ?? $model;
        $data = self::payload($model);
        $imageFile = self::localImageFile($model->image_path);
        $workbookFile = self::localWorkbookFile($model);

        $fields = [
            'data' => json_encode($data),
            'slug_before' => (string) ($slugBefore ?: $model->slug),
            'image_sha1' => $imageFile ? sha1_file($imageFile) : '',
            'workbook_sha1' => $workbookFile ? sha1_file($workbookFile) : '',
        ];

        return self::attempt("save {$type} \"{$model->slug}\"", function () use ($type, $fields, $imageFile, $workbookFile) {
            $response = self::request()->post(self::url("{$type}"), $fields);

            // The live site does not have the image or the PDF workbook yet: send the missing files once.
            $sendImage = $imageFile && $response->successful() && $response->json('needs_image');
            $sendWorkbook = $workbookFile && $response->successful() && $response->json('needs_workbook');
            if ($sendImage || $sendWorkbook) {
                $request = self::request();
                if ($sendImage) {
                    $request = $request->attach('image', file_get_contents($imageFile), basename($imageFile));
                }
                if ($sendWorkbook) {
                    $request = $request->attach('workbook', file_get_contents($workbookFile), basename($workbookFile));
                }
                $response = $request->post(self::url("{$type}"), $fields);
            }

            return $response;
        });
    }

    /** Delete the record on the live site. */
    public static function delete(string $type, string $slug): bool
    {
        return self::attempt("delete {$type} \"{$slug}\"", fn () => self::request()
            ->post(self::url("{$type}/delete"), ['slug' => $slug]));
    }

    public static function payload(Model $model): array
    {
        $type = self::typeOf($model);
        $data = [];
        foreach (self::TYPES[$type]['fields'] as $field) {
            $value = $model->getAttribute($field);
            $data[$field] = $value instanceof DateTimeInterface ? $value->format('Y-m-d') : $value;
        }

        if ($model instanceof Course) {
            $data['lessons'] = $model->lessons()->get()
                ->map(fn ($lesson) => $lesson->only(self::LESSON_FIELDS))
                ->values()
                ->all();
        }

        return $data;
    }

    private static function attempt(string $what, callable $send): bool
    {
        try {
            $response = $send();
            if ($response->successful()) {
                return true;
            }
            $message = $response->json('message') ?: ('HTTP ' . $response->status());
        } catch (Throwable $e) {
            $message = $e->getMessage();
        }

        $message = "Could not {$what} on the live site: {$message}";
        self::$errors[] = $message;
        Log::warning('[site-sync] ' . $message);

        return false;
    }

    private static function request()
    {
        return Http::withToken((string) config('services.site_sync.token'))
            ->acceptJson()
            ->asMultipart()
            ->timeout(60);
    }

    private static function url(string $path): string
    {
        return rtrim((string) config('services.site_sync.remote_url'), '/') . '/api/site-sync/' . $path;
    }

    /** Full path of a course's PDF workbook (private disk) on this machine, or null. */
    private static function localWorkbookFile(Model $model): ?string
    {
        $path = $model instanceof Course ? $model->workbook_path : null;
        if (! $path || str_contains($path, '..') || ! Storage::disk('local')->exists($path)) {
            return null;
        }

        return Storage::disk('local')->path($path);
    }

    /** Full path of the image file on this machine, or null. */
    private static function localImageFile(?string $path): ?string
    {
        if (! $path || str_starts_with($path, 'http') || str_contains($path, '..')) {
            return null;
        }

        $clean = ltrim(preg_replace('~^/?storage/~', '', $path), '/');
        foreach ([Storage::disk('public')->path($clean), public_path($clean), public_path('storage/' . $clean)] as $file) {
            if (is_file($file)) {
                return $file;
            }
        }

        return null;
    }
}
