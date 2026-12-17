<?php

namespace App\Filament\Resources\WisdomItems\Pages;

use App\Filament\Resources\WisdomItems\WisdomItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWisdomItems extends ListRecords
{
    protected static string $resource = WisdomItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
