<?php

namespace App\Filament\Resources\GuidanceCards\Pages;

use App\Filament\Resources\GuidanceCards\GuidanceCardResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGuidanceCard extends EditRecord
{
    protected static string $resource = GuidanceCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
