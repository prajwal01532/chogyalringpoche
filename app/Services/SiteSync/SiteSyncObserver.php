<?php

namespace App\Services\SiteSync;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseLesson;
use Filament\Notifications\Notification;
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

    /** Show failed pushes to the admin as a notification. */
    public static function notifyErrors(): void
    {
        foreach (SiteSync::takeErrors() as $error) {
            Notification::make()
                ->title('Not updated on the live site')
                ->body($error)
                ->danger()
                ->persistent()
                ->send();
        }
    }
}
