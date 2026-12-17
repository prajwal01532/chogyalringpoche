<?php

namespace App\Filament\Resources\Courses\Pages;

use App\Filament\Resources\Courses\CourseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCourse extends EditRecord
{
    protected static string $resource = CourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $this->record->syncLessonSettings();

        // Send the course and its lessons to the live site
        \App\Services\SiteSync\SiteSync::flush();
        \App\Services\SiteSync\SiteSyncObserver::notifyErrors();

        // Show the corrected values (free preview, lesson count) in the form
        $this->fillForm();
    }
}
