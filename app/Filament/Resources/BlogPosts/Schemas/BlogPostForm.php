<?php

namespace App\Filament\Resources\BlogPosts\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('category')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. Wisdom, Meditation'),
                TextInput::make('author')
                    ->required()
                    ->maxLength(255)
                    ->default('Chogyal Rinpoche'),
                FileUpload::make('image_path')
                    ->label('Image')
                    ->directory('blog')
                    ->disk('public')
                    ->image()
                    ->required(),
                TextInput::make('reading_time')
                    ->required()
                    ->maxLength(255)
                    ->default('5 min'),
                Textarea::make('excerpt')
                    ->required()
                    ->rows(3),
                RichEditor::make('content')
                    ->required(),
                Toggle::make('is_featured')
                    ->label('Is Featured')
                    ->default(false),
                Toggle::make('is_active')
                    ->label('Is Active')
                    ->default(true),
                DatePicker::make('published_at')
                    ->required(),
            ]);
    }
}
