<?php

namespace App\Filament\Resources\WisdomItems\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WisdomItemForm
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
                Select::make('type')
                    ->options([
                        'video' => 'Video',
                        'article' => 'Article',
                        'audio' => 'Audio',
                    ])
                    ->required(),
                TextInput::make('duration')
                    ->placeholder('e.g. 46 min')
                    ->required()
                    ->maxLength(255),
                TextInput::make('location')
                    ->placeholder('e.g. Pharping')
                    ->maxLength(255),
                FileUpload::make('image_path')
                    ->label('Image')
                    ->directory('images')
                    ->disk('public')
                    ->image()
                    ->required(),
                TextInput::make('link')
                    ->maxLength(255),
                Toggle::make('is_featured')
                    ->label('Is Featured')
                    ->default(false),
                DatePicker::make('published_at')
                    ->required(),
            ]);
    }
}
