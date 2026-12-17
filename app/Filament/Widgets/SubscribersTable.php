<?php

namespace App\Filament\Widgets;

use App\Models\Subscriber;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class SubscribersTable extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Newsletter Subscribers';

    public static function canView(): bool
    {
        return request()->query('tab') === 'subscribers';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Subscriber::query()->latest()
            )
            ->columns([
                TextColumn::make('email')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Subscribed At')
                    ->dateTime()
                    ->sortable(),
            ]);
    }
}
