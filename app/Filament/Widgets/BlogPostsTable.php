<?php

namespace App\Filament\Widgets;

use App\Models\BlogPost;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class BlogPostsTable extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Blog Posts';

    public static function canView(): bool
    {
        return request()->query('tab') === 'posts';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                BlogPost::query()->latest()
            )
            ->columns([
                TextColumn::make('title')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('category')
                    ->sortable(),
                TextColumn::make('author')
                    ->sortable(),
                TextColumn::make('published_at')
                    ->label('Published At')
                    ->date()
                    ->sortable(),
            ]);
    }
}
