<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Admin panel dates and times in the admin's own time zone (stored as UTC)
        \Filament\Support\Facades\FilamentTimezone::set(fn () => \App\Support\BrowserTimezone::get());

        // Filament's table and pagination views call Number::format(), which needs
        // the PHP "intl" extension. Local XAMPP PHP lacks it, so use copies of those
        // views that use number_format(). Not active where intl is installed.
        if (! extension_loaded('intl')) {
            \Illuminate\Support\Facades\View::prependNamespace('filament-tables', resource_path('views/intl-fallback/filament-tables'));
            \Illuminate\Support\Facades\View::prependNamespace('filament', resource_path('views/intl-fallback/filament'));
        }

        // Send blog post and course changes made in the local admin to the live site.
        if (\App\Services\SiteSync\SiteSync::sends()) {
            foreach ([\App\Models\BlogPost::class, \App\Models\Course::class, \App\Models\CourseLesson::class] as $model) {
                $model::observe(\App\Services\SiteSync\SiteSyncObserver::class);
            }
            // Courses changed outside the course pages (which send right away) go out at the end of the request.
            $this->app->terminating(fn () => \App\Services\SiteSync\SiteSync::flush());
        }

        // Automatically optimize all uploaded images to <= 250 KB
        \Filament\Forms\Components\FileUpload::configureUsing(function (\Filament\Forms\Components\FileUpload $fileUpload) {
            $fileUpload
                ->image()
                ->afterStateUpdated(function ($state) {
                    if (!$state) return;
                    $files = is_array($state) ? $state : [$state];
                    foreach ($files as $file) {
                        if (is_string($file)) {
                            $path = storage_path('app/public/' . ltrim($file, '/'));
                            if (!file_exists($path)) {
                                $path = public_path(ltrim($file, '/'));
                            }
                            \App\Services\ImageOptimizer::optimize($path, 250000);
                        }
                    }
                });
        });
    }
}
