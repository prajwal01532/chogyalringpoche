<?php

namespace App\Filament\Resources\StudentMessages\Actions;

use App\Models\StudentMessage;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;

/**
 * Delete / restore for "Messages to users". Deleting only removes the message from this admin list:
 * users who received it still see it in their Messages and in their chat with Rinpoche.
 */
class AdminDeleteActions
{
    private const NOTE = 'It is removed from this list only. Users who received it keep it in their Messages and chat. You can bring it back with the "Deleted messages" filter.';

    public static function delete(): Action
    {
        return Action::make('adminDelete')
            ->label('Delete')
            ->icon(Heroicon::OutlinedTrash)
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading('Delete this message?')
            ->modalDescription(self::NOTE)
            ->modalSubmitActionLabel('Delete')
            ->visible(fn (StudentMessage $record) => $record->admin_deleted_at === null)
            ->action(fn (StudentMessage $record) => $record->deleteForAdmin())
            ->successNotificationTitle('Message deleted from the admin list');
    }

    public static function restore(): Action
    {
        return Action::make('adminRestore')
            ->label('Restore')
            ->icon(Heroicon::OutlinedArrowUturnLeft)
            ->color('gray')
            ->visible(fn (StudentMessage $record) => $record->admin_deleted_at !== null)
            ->action(fn (StudentMessage $record) => $record->restoreForAdmin())
            ->successNotificationTitle('Message restored');
    }

    public static function bulkDelete(): BulkAction
    {
        return BulkAction::make('adminBulkDelete')
            ->label('Delete selected')
            ->icon(Heroicon::OutlinedTrash)
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading('Delete the selected messages?')
            ->modalDescription(self::NOTE)
            ->modalSubmitActionLabel('Delete')
            ->action(fn (Collection $records) => $records->each->deleteForAdmin())
            ->deselectRecordsAfterCompletion()
            ->successNotificationTitle('Messages deleted from the admin list');
    }

    public static function bulkRestore(): BulkAction
    {
        return BulkAction::make('adminBulkRestore')
            ->label('Restore selected')
            ->icon(Heroicon::OutlinedArrowUturnLeft)
            ->action(fn (Collection $records) => $records->each->restoreForAdmin())
            ->deselectRecordsAfterCompletion()
            ->successNotificationTitle('Messages restored');
    }
}
