<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class EventsTable extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Upcoming Events';

    public static function canView(): bool
    {
        return request()->query('tab') === 'events';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Event::query()->latest()
            )
            ->columns([
                TextColumn::make('title')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('category')
                    ->sortable(),
                TextColumn::make('event_date')
                    ->label('Event Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('location')
                    ->sortable()
                    ->searchable(),
            ]);
    }
}
