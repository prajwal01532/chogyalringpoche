<?php

namespace App\Filament\Resources\StudentMessages\Pages;

use App\Filament\Resources\StudentMessages\StudentMessageResource;
use App\Filament\Resources\Students\StudentResource;
use App\Models\Student;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;

class ManageStudentMessages extends ManageRecords
{
    protected static string $resource = StudentMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('newMessage')
                ->label('New message')
                ->icon(Heroicon::OutlinedPencilSquare)
                ->modalHeading('Send a message to users')
                ->modalDescription('It appears in each user\'s chat with ' . \App\Models\ChatMessage::RINPOCHE_NAME . ' on their dashboard, and can also be emailed.')
                ->modalSubmitActionLabel('Send message')
                ->modalWidth('3xl')
                ->schema([
                    ToggleButtons::make('audience')
                        ->label('Send to')
                        ->options([
                            'all' => 'All users (' . Student::count() . ')',
                            'selected' => 'Choose users',
                        ])
                        ->icons([
                            'all' => Heroicon::OutlinedUserGroup,
                            'selected' => Heroicon::OutlinedCheckCircle,
                        ])
                        ->default('all')
                        ->inline()
                        ->live()
                        ->required(),

                    CheckboxList::make('students')
                        ->label('Users')
                        ->options(fn () => Student::orderBy('name')->orderBy('email')->get(['id', 'name', 'email'])
                            ->mapWithKeys(fn (Student $s) => [$s->id => $s->display_name])
                            ->all())
                        ->descriptions(fn () => Student::pluck('email', 'id')->all())
                        ->searchable()
                        ->searchPrompt('Search by name or email')
                        ->noSearchResultsMessage('No user matches this search.')
                        ->bulkToggleable()
                        ->columns(2)
                        ->gridDirection('row')
                        ->visible(fn (Get $get) => $get('audience') === 'selected')
                        ->required(fn (Get $get) => $get('audience') === 'selected')
                        ->validationMessages(['required' => 'Tick at least one user.']),

                    ...StudentResource::messageFields(),
                ])
                ->action(function (array $data) {
                    $students = $data['audience'] === 'all'
                        ? Student::all()
                        : Student::whereIn('id', $data['students'] ?? [])->get();

                    StudentResource::sendMessage($students, $data);
                }),
        ];
    }
}
