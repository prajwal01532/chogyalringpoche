<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Students\StudentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStudent extends ViewRecord
{
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            StudentResource::messageAction(),
            EditAction::make(),
            DeleteAction::make()
                ->modalDescription('This deletes the user with their purchases, progress and messages. Payments in Dodo are not affected.'),
        ];
    }
}
