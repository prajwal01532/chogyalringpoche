<?php

namespace App\Filament\Resources\CoursePurchases;

use App\Filament\Resources\CoursePurchases\Pages\ManageCoursePurchases;
use App\Models\Course;
use App\Models\CoursePurchase;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * Who bought which course. Rows come from Dodo webhooks; an admin can also give a course
 * to someone (no payment) or lock a purchase by changing its status.
 */
class CoursePurchaseResource extends Resource
{
    protected static ?string $model = CoursePurchase::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|\UnitEnum|null $navigationGroup = 'Site Content';

    protected static ?string $navigationLabel = 'Course purchases';

    protected static ?string $modelLabel = 'course purchase';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Student email')
                    ->helperText('They sign in with this email on /my-courses/sign-in.')
                    ->email()
                    ->required()
                    ->visibleOn('create'),
                Select::make('course_id')
                    ->label('Course')
                    ->options(fn () => Course::orderBy('title')->pluck('title', 'id'))
                    ->searchable()
                    ->required()
                    ->disabledOn('edit'),
                Select::make('status')
                    ->options(CoursePurchase::STATUSES)
                    ->default(CoursePurchase::PAID)
                    ->required()
                    ->helperText('Only "Paid" unlocks the lessons. Refunds and disputes from Dodo update this by themselves.'),
                DateTimePicker::make('expires_at')
                    ->label('Access until')
                    ->seconds(false)
                    ->helperText('Empty = lifetime access (or, when giving a course, the course\'s own access period). Change it to extend or end access.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('student.email')->label('User')->searchable(),
                TextColumn::make('course.title')->label('Course')->searchable()->limit(40),
                TextColumn::make('amount_label')->label('Amount'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => $state === CoursePurchase::PAID ? 'success' : 'danger'),
                TextColumn::make('paid_at')->label('Date')->dateTime('M d, Y H:i')->sortable(),
                TextColumn::make('expires_at')->label('Access until')->date('M d, Y')->placeholder('Lifetime')->sortable()
                    ->color(fn (CoursePurchase $record) => $record->isExpired() ? 'danger' : null),
                TextColumn::make('dodo_payment_id')->label('Dodo payment')->copyable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options(CoursePurchase::STATUSES),
                SelectFilter::make('course_id')->label('Course')->options(fn () => Course::orderBy('title')->pluck('title', 'id')),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCoursePurchases::route('/'),
        ];
    }
}
