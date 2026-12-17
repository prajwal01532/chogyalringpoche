<?php

namespace App\App\Filament\Resources\GuidanceCards\Schemas; // Wait, let's verify namespace. In GuidanceCardResource, it was namespace App\Filament\Resources\GuidanceCards; so Schemas is namespace App\Filament\Resources\GuidanceCards\Schemas;
// Let's write the correct namespace.
namespace App\Filament\Resources\GuidanceCards\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GuidanceCardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->required()
                    ->rows(3),
                FileUpload::make('image_path')
                    ->label('Image')
                    ->directory('images')
                    ->disk('public')
                    ->image()
                    ->required(),
                Select::make('icon_type')
                    ->label('Icon Type')
                    ->options([
                        'mandala' => 'Mandala',
                        'book' => 'Book',
                        'heart' => 'Heart',
                        'mic' => 'Mic',
                    ])
                    ->required(),
                TextInput::make('link')
                    ->maxLength(255),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ]);
    }
}
