<?php

namespace App\Filament\Pages;

use App\Models\SiteContent;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Actions;

class ManageContactContent extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-envelope';

    protected static string|\UnitEnum|null $navigationGroup = 'Site Content';

    protected static ?string $navigationLabel = 'Contact Page Settings';

    protected static ?string $title = 'Contact Page Settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteContent::all()->pluck('value', 'key')->toArray();
        $this->form->fill($settings);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    EmbeddedSchema::make('form'),
                ])
                ->id('form'),
            ]);
    }

    private function saveKeys(array $keys): void
    {
        $allData = $this->form->getState();

        foreach ($keys as $key) {
            if (array_key_exists($key, $allData)) {
                SiteContent::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $allData[$key],
                        'section' => 'contact',
                        'type' => 'text',
                    ]
                );
            }
        }

        Notification::make()
            ->title('Contact settings saved successfully!')
            ->success()
            ->send();
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->statePath('data')
            ->schema([
                Section::make('Contact Hubs')
                    ->schema([
                        TextInput::make('hubs_title')->label('Hubs Title'),
                        Section::make('Hub 1')
                            ->schema([
                                TextInput::make('hub_1_title')->label('Title'),
                                Textarea::make('hub_1_desc')->label('Description')->rows(2),
                                TextInput::make('hub_1_email')->label('Email')->email(),
                            ]),
                        Section::make('Hub 2')
                            ->schema([
                                TextInput::make('hub_2_title')->label('Title'),
                                Textarea::make('hub_2_desc')->label('Description')->rows(2),
                                TextInput::make('hub_2_email')->label('Email')->email(),
                            ]),
                        Section::make('Hub 3')
                            ->schema([
                                TextInput::make('hub_3_title')->label('Title'),
                                Textarea::make('hub_3_desc')->label('Description')->rows(2),
                                TextInput::make('hub_3_email')->label('Email')->email(),
                            ]),
                        Section::make('Hub 4')
                            ->schema([
                                TextInput::make('hub_4_title')->label('Title'),
                                Textarea::make('hub_4_desc')->label('Description')->rows(2),
                                TextInput::make('hub_4_email')->label('Email')->email(),
                            ]),
                    ]),

                Actions::make([
                    Action::make('saveContactSettings')
                        ->label('Save Contact Page Settings')
                        ->color('primary')
                        ->icon('heroicon-o-check')
                        ->action(fn () => $this->saveKeys([
                            'hubs_title',
                            'hub_1_title', 'hub_1_desc', 'hub_1_email',
                            'hub_2_title', 'hub_2_desc', 'hub_2_email',
                            'hub_3_title', 'hub_3_desc', 'hub_3_email',
                            'hub_4_title', 'hub_4_desc', 'hub_4_email',
                        ])),
                ]),
            ]);
    }
}
