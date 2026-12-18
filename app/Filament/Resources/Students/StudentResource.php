<?php

namespace App\Filament\Resources\Students;

use App\Filament\Resources\Students\Pages\EditStudent;
use App\Filament\Resources\Students\Pages\ListStudents;
use App\Filament\Resources\Students\Pages\ViewStudent;
use App\Models\Course;
use App\Models\CoursePurchase;
use App\Models\Student;
use App\Models\StudentMessage;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Website users (registered and/or buyers): their details, courses, progress and messages.
 * Select any number of them to send a message (dashboard inbox + email).
 */
class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $slug = 'users';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|\UnitEnum|null $navigationGroup = 'Users';

    protected static ?string $navigationLabel = 'Users';

    protected static ?string $modelLabel = 'user';

    protected static ?string $recordTitleAttribute = 'email';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->maxLength(255),
            TextInput::make('email')->email()->required()->maxLength(255)->unique(ignoreRecord: true)
                ->dehydrateStateUsing(fn (string $state) => Student::normaliseEmail($state))
                ->helperText('Changing it changes where the user signs in and receives emails.'),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Details')->columns(3)->columnSpanFull()->schema([
                TextEntry::make('name')->placeholder('—'),
                TextEntry::make('email')->copyable(),
                TextEntry::make('email_verified_at')->label('Email confirmed')->dateTime('M d, Y H:i')->placeholder('Not confirmed'),
                TextEntry::make('created_at')->label('Joined')->dateTime('M d, Y H:i'),
                TextEntry::make('last_login_at')->label('Last sign-in')->since()->placeholder('Never'),
                TextEntry::make('sign_in_method')->label('Signs in with')
                    ->state(fn (Student $record) => $record->password ? 'Password or email link' : 'Email link only'),
                TextEntry::make('total_spent')->label('Total paid')
                    ->state(fn (Student $record) => '$' . number_format($record->purchases()->where('status', CoursePurchase::PAID)->sum('amount') / 100, 2)),
                TextEntry::make('unread')->label('Unread messages')
                    ->state(fn (Student $record) => $record->unreadMessagesCount()),
            ]),

            Section::make('Courses, access & progress')->columnSpanFull()->schema([
                RepeatableEntry::make('purchases')->hiddenLabel()->columns(5)
                    ->placeholder('No courses yet.')
                    ->schema([
                        TextEntry::make('course.title')->label('Course'),
                        TextEntry::make('status')->badge()
                            ->state(fn (CoursePurchase $record) => $record->isExpired() ? 'expired' : $record->status)
                            ->color(fn (string $state) => $state === CoursePurchase::PAID ? 'success' : 'danger'),
                        TextEntry::make('amount_label')->label('Paid'),
                        TextEntry::make('access')->label('Access')
                            ->state(fn (CoursePurchase $record) => $record->expires_at === null
                                ? 'Lifetime'
                                : $record->expires_at->format('M d, Y') . ($record->isExpired() ? ' (ended)' : " ({$record->days_left} days left)")),
                        TextEntry::make('progress')->label('Progress')
                            ->state(function (CoursePurchase $record) {
                                if (!$record->course) {
                                    return '—';
                                }
                                $p = $record->course->progressFor($record->student);

                                return "{$p['done']}/{$p['total']} lessons · {$p['percent']}%" . ($p['time_left'] ? " · {$p['time_left']} left" : '');
                            }),
                    ]),
            ]),

            Section::make('Messages received')->columnSpanFull()->collapsed()->schema([
                RepeatableEntry::make('messages')->hiddenLabel()->columns(3)
                    ->placeholder('No messages yet.')
                    ->schema([
                        TextEntry::make('subject'),
                        TextEntry::make('created_at')->label('Sent')->dateTime('M d, Y H:i'),
                        TextEntry::make('pivot.read_at')->label('Read')->dateTime('M d, Y H:i')->placeholder('Not read yet'),
                    ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withCount(['purchases as active_courses_count' => fn ($q) => $q->active()])
                ->withSum(['purchases as paid_total' => fn ($q) => $q->where('status', CoursePurchase::PAID)], 'amount'))
            ->columns([
                TextColumn::make('name')->searchable()->sortable()->placeholder('—'),
                TextColumn::make('email')->searchable()->sortable()->copyable(),
                IconColumn::make('email_verified_at')->label('Confirmed')->boolean()
                    ->state(fn (Student $record) => $record->email_verified_at !== null),
                TextColumn::make('active_courses_count')->label('Courses')->sortable()->badge()->color('gray'),
                TextColumn::make('paid_total')->label('Paid')->sortable()
                    ->formatStateUsing(fn ($state) => '$' . number_format(((int) $state) / 100, 2))->placeholder('$0.00'),
                TextColumn::make('last_login_at')->label('Last sign-in')->since()->sortable()->placeholder('Never'),
                TextColumn::make('created_at')->label('Joined')->date('M d, Y')->sortable(),
            ])
            ->filters([
                TernaryFilter::make('email_verified_at')->label('Email confirmed')->nullable(),
                Filter::make('buyers')->label('Has an active course')
                    ->query(fn (Builder $query) => $query->whereHas('purchases', fn ($q) => $q->active())),
                SelectFilter::make('course')->label('Owns course')
                    ->options(fn () => Course::orderBy('title')->pluck('title', 'id'))
                    ->query(fn (Builder $query, array $data) => filled($data['value'] ?? null)
                        ? $query->whereHas('purchases', fn ($q) => $q->active()->where('course_id', $data['value']))
                        : $query),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                self::messageBulkAction(),
            ]);
    }

    /** Fields of the "send a message" form, shared by the bulk action and the single-user action. */
    public static function messageFields(): array
    {
        return [
            TextInput::make('subject')->required()->maxLength(200)
                ->helperText('Each user receives it as: "Hello, {their name}", then this subject in bold, then the message.'),
            Textarea::make('body')->label('Message')->required()->rows(8)->maxLength(10000)
                ->helperText('Plain text. Line breaks are kept. No need to write a greeting: "Hello, {name}" is added for each user. It appears in their chat and under Messages on their dashboard.'),
            Toggle::make('email')->label('Also send it by email')->default(true)
                ->helperText('Emails are sent in the background, one per user.'),
        ];
    }

    public static function sendMessage(iterable $students, array $data): void
    {
        $message = StudentMessage::send($students, $data['subject'], $data['body'], (bool) ($data['email'] ?? true), auth()->user());

        Notification::make()
            ->title('Message sent to ' . $message->recipients()->count() . ' user(s)')
            ->body($message->emailed ? 'Emails are on their way.' : 'Shown in their dashboard only.')
            ->success()
            ->send();
    }

    public static function messageBulkAction(): BulkAction
    {
        return BulkAction::make('message')
            ->label('Send message')
            ->icon(Heroicon::OutlinedEnvelope)
            ->modalHeading('Message the selected users')
            ->modalSubmitActionLabel('Send')
            ->schema(self::messageFields())
            ->action(fn (Collection $records, array $data) => self::sendMessage($records, $data))
            ->deselectRecordsAfterCompletion();
    }

    public static function messageAction(): Action
    {
        return Action::make('message')
            ->label('Send message')
            ->icon(Heroicon::OutlinedEnvelope)
            ->modalSubmitActionLabel('Send')
            ->schema(self::messageFields())
            ->action(fn (Student $record, array $data) => self::sendMessage([$record], $data));
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudents::route('/'),
            'view' => ViewStudent::route('/{record}'),
            'edit' => EditStudent::route('/{record}/edit'),
        ];
    }
}
