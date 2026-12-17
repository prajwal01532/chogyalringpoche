<?php

namespace App\Filament\Resources\GuidanceCards;

use App\Filament\Resources\GuidanceCards\Pages\CreateGuidanceCard;
use App\Filament\Resources\GuidanceCards\Pages\EditGuidanceCard;
use App\Filament\Resources\GuidanceCards\Pages\ListGuidanceCards;
use App\Filament\Resources\GuidanceCards\Schemas\GuidanceCardForm;
use App\Filament\Resources\GuidanceCards\Tables\GuidanceCardsTable;
use App\Models\GuidanceCard;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GuidanceCardResource extends Resource
{
    protected static ?string $model = GuidanceCard::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|\UnitEnum|null $navigationGroup = 'Site Content';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return GuidanceCardForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GuidanceCardsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGuidanceCards::route('/'),
            'create' => CreateGuidanceCard::route('/create'),
            'edit' => EditGuidanceCard::route('/{record}/edit'),
        ];
    }
}
