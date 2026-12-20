<?php

namespace App\Services\SiteSync;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseLesson;
use Illuminate\Database\Eloquent\Model;

/**
 * Watches the local admin's saves and deletes and sends them to the live site.
 * Registered only on the copy that sends (see AppServiceProvider).
 */
class SiteSyncObserver
{
    public function saved(Model $model): void
    {
        if (! SiteSync::sendsAutomatically()) {
            return;
        }

        // Slug the record had before this save (the original is reset only after "saved").
        $slugBefore = $model->wasRecentlyCreated ? null : $model->getOriginal('slug');

        if ($model instanceof BlogPost) {
            SiteSync::push($model, $slugBefore);
            self::notifyErrors();
        } elseif ($model instanceof Course) {
            SiteSync::markCourse($model, $slugBefore);
        } elseif ($model instanceof CourseLesson) {
            SiteSync::markCourseId($model->course_id);
        }
    }

    public function deleted(Model $model): void
    {
        if (! SiteSync::sendsAutomatically()) {
            return;
        }

        if ($model instanceof BlogPost) {
            SiteSync::delete('blog-posts', $model->getOriginal('slug') ?: $model->slug);
            self::notifyErrors();
        } elseif ($model instanceof Course) {
            SiteSync::forgetCourse($model->getKey());
            SiteSync::delete('courses', $model->getOriginal('slug') ?: $model->slug);
            self::notifyErrors();
        } elseif ($model instanceof CourseLesson) {
            SiteSync::markCourseId($model->course_id);
        }
    }

    /**
     * Failed pushes: no notification in the admin, only a warning in the browser console (DevTools → Console).
     * They are also written to storage/logs/laravel.log by SiteSync.
     */
    public static function notifyErrors(): void
    {
        $component = \Livewire\Livewire::current();

        foreach (SiteSync::takeErrors() as $error) {
            $component?->js('console.warn(' . json_encode('[site-sync] Not updated on the live site: ' . $error, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . ')');
        }
    }
}
