<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Project Tabs')
                    ->tabs([
                        Tabs\Tab::make('General Information')
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (string $operation, $state, $set) => $operation === 'create' ? $set('slug', \Illuminate\Support\Str::slug($state)) : null),
                                TextInput::make('slug')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255),
                                TextInput::make('badge')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('tagline')
                                    ->required()
                                    ->maxLength(255),
                                FileUpload::make('image')
                                    ->directory('images/projects')
                                    ->disk('public')
                                    ->image()
                                    ->required(),
                            ]),
                        Tabs\Tab::make('Description')
                            ->schema([
                                Repeater::make('description')
                                    ->simple(
                                        Textarea::make('paragraph')
                                            ->required()
                                            ->rows(3)
                                    )
                                    ->required()
                                    ->minItems(1),
                            ]),
                        Tabs\Tab::make('Details & Specs')
                            ->schema([
                                KeyValue::make('details')
                                    ->required()
                                    ->keyLabel('Specification')
                                    ->valueLabel('Detail'),
                            ]),
                    ])
            ]);
    }
}
