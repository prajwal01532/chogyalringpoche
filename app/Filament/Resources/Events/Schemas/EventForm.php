<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EventForm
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
                Select::make('category')
                    ->options([
                        'retreat' => 'Retreat',
                        'yoga' => 'Yoga',
                        'seminar' => 'Seminar',
                    ])
                    ->required(),
                DatePicker::make('event_date')
                    ->required(),
                TextInput::make('location')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('image_path')
                    ->label('Image')
                    ->directory('images')
                    ->disk('public')
                    ->image()
                    ->required(),
                TextInput::make('link')
                    ->maxLength(255),
                Toggle::make('is_active')
                    ->label('Is Active')
                    ->default(true),
            ]);
    }
}
