<?php

namespace App\Filament\Resources\Courses\Tables;

use App\Models\Course;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CoursesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('start_date', 'desc')
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Cover'),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category')
                    ->badge(),
                TextColumn::make('format')
                    ->formatStateUsing(fn ($state) => Course::FORMATS[$state] ?? $state)
                    ->badge()
                    ->color('gray'),
                TextColumn::make('start_date')
                    ->date()
                    ->placeholder('Self-paced')
                    ->sortable(),
                TextColumn::make('price')
                    ->formatStateUsing(fn ($state, Course $record) => $record->currency . ' ' . number_format((float) $state, 2))
                    ->placeholder('Free')
                    ->sortable(),
                TextColumn::make('release_date')
                    ->label('Opens')
                    ->date()
                    ->placeholder('Open now')
                    ->color(fn (Course $record) => $record->isReleased() ? null : 'warning')
                    ->sortable(),
                TextColumn::make('social_keyword')
                    ->label('Keyword')
                    ->badge()
                    ->color('gray')
                    ->placeholder('—')
                    ->toggleable(),
                IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),
                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
            ])
            ->filters([
                SelectFilter::make('format')->options(Course::FORMATS),
                SelectFilter::make('level')->options(Course::LEVELS),
                TernaryFilter::make('is_active')->label('Active'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
