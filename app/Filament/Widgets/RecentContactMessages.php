<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentContactMessages extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        $tab = request()->query('tab');
        return empty($tab) || $tab === 'messages';
    }

    public function getHeading(): string
    {
        return request()->query('tab') === 'messages' ? 'Contact Messages' : 'Recent Contact Messages';
    }

    public function table(Table $table): Table
    {
        $isTabActive = request()->query('tab') === 'messages';

        $query = ContactMessage::query()->latest();
        if (!$isTabActive) {
            $query->limit(5);
        }

        return $table
            ->query($query)
            ->columns([
                TextColumn::make('created_at')
                    ->label('Received At')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('subject')
                    ->searchable(),
            ])
            ->paginated($isTabActive);
    }
}
