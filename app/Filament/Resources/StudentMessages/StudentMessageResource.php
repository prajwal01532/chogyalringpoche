<?php

namespace App\Filament\Resources\StudentMessages;

use App\Filament\Resources\StudentMessages\Pages\ManageStudentMessages;
use App\Models\StudentMessage;
use BackedEnum;
use App\Filament\Resources\StudentMessages\Actions\AdminDeleteActions;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/** Messages to users: send a new one (all users or chosen ones) and see who has read each. Also sendable from Users. */
class StudentMessageResource extends Resource
{
    protected static ?string $model = StudentMessage::class;

    protected static ?string $slug = 'user-messages';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|\UnitEnum|null $navigationGroup = 'Users';

    protected static ?string $navigationLabel = 'Messages to users';

    protected static ?string $modelLabel = 'message';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('subject')->columnSpanFull(),
            TextEntry::make('body')->label('Message')->columnSpanFull()
                ->formatStateUsing(fn (string $state) => nl2br(e($state)))->html(),
            RepeatableEntry::make('recipients')->label('Sent to')->columns(2)->columnSpanFull()->schema([
                TextEntry::make('email'),
                TextEntry::make('pivot.read_at')->label('Read')->dateTime('M d, Y H:i')->placeholder('Not read yet'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->withCount([
                'recipients',
                'recipients as read_count' => fn ($q) => $q->whereNotNull('student_message_recipients.read_at'),
            ]))
            ->columns([
                TextColumn::make('subject')->searchable()->limit(60),
                TextColumn::make('recipients_count')->label('Users'),
                TextColumn::make('read_count')->label('Read'),
                IconColumn::make('emailed')->label('Emailed')->boolean(),
                TextColumn::make('sender.name')->label('Sent by')->placeholder('—'),
                TextColumn::make('created_at')->label('Sent')->dateTime('M d, Y H:i')->sortable(),
            ])
            ->filters([
                // Deleted messages are hidden here only; users still have them.
                TernaryFilter::make('admin_deleted')
                    ->label('Deleted messages')
                    ->placeholder('Hide deleted')
                    ->trueLabel('Only deleted')
                    ->falseLabel('Hide deleted')
                    ->queries(
                        true: fn (Builder $q) => $q->whereNotNull('admin_deleted_at'),
                        false: fn (Builder $q) => $q->whereNull('admin_deleted_at'),
                        blank: fn (Builder $q) => $q->whereNull('admin_deleted_at'),
                    ),
            ])
            ->recordActions([
                ViewAction::make(),
                AdminDeleteActions::delete(),
                AdminDeleteActions::restore(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    AdminDeleteActions::bulkDelete(),
                    AdminDeleteActions::bulkRestore(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageStudentMessages::route('/'),
        ];
    }
}
