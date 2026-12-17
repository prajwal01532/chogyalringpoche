<?php

namespace App\Filament\Resources\WisdomItems;

use App\Filament\Resources\WisdomItems\Pages\CreateWisdomItem;
use App\Filament\Resources\WisdomItems\Pages\EditWisdomItem;
use App\Filament\Resources\WisdomItems\Pages\ListWisdomItems;
use App\Filament\Resources\WisdomItems\Schemas\WisdomItemForm;
use App\Filament\Resources\WisdomItems\Tables\WisdomItemsTable;
use App\Models\WisdomItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WisdomItemResource extends Resource
{
    protected static ?string $model = WisdomItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Media Items';

    protected static ?string $modelLabel = 'Media Item';

    protected static ?string $pluralModelLabel = 'Media Items';

    protected static string|\UnitEnum|null $navigationGroup = 'Site Content';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return WisdomItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WisdomItemsTable::configure($table);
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
            'index' => ListWisdomItems::route('/'),
            'create' => CreateWisdomItem::route('/create'),
            'edit' => EditWisdomItem::route('/{record}/edit'),
        ];
    }
}
