<?php

namespace App\Filament\Resources\GuidanceCards\Pages;

use App\Filament\Resources\GuidanceCards\GuidanceCardResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGuidanceCards extends ListRecords
{
    protected static string $resource = GuidanceCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
