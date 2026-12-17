<?php

namespace App\Filament\Resources\Courses\Pages;

use App\Filament\Resources\Courses\CourseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCourse extends CreateRecord
{
    protected static string $resource = CourseResource::class;

    protected function afterCreate(): void
    {
        $this->record->syncLessonSettings();

        // Send the course and its lessons to the live site
        \App\Services\SiteSync\SiteSync::flush();
        \App\Services\SiteSync\SiteSyncObserver::notifyErrors();
    }
}
