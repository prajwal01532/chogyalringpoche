<?php

namespace App\Filament\Resources\WisdomItems\Pages;

use App\Filament\Resources\WisdomItems\WisdomItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWisdomItem extends EditRecord
{
    protected static string $resource = WisdomItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
