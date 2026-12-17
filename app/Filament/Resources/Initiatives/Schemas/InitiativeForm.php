<?php

namespace App\Filament\Resources\Initiatives\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InitiativeForm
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
                TextInput::make('link')
                    ->maxLength(255),
                Toggle::make('is_featured')
                    ->label('Is Featured Card')
                    ->default(false),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ]);
    }
}
