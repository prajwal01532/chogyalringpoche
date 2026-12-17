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

class ManageDonationsContent extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-heart';

    protected static string|\UnitEnum|null $navigationGroup = 'Site Content';

    protected static ?string $navigationLabel = 'Donations Page Settings';

    protected static ?string $title = 'Donations Page Settings';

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
                    ['value' => $allData[$key]]
                );
            }
        }

        Notification::make()
            ->title('Donations settings saved successfully!')
            ->success()
            ->send();
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->statePath('data')
            ->schema([
                Section::make('Hero Banner')
                    ->schema([
                        TextInput::make('hero_label')->label('Hero Label'),
                        TextInput::make('hero_title')->label('Hero Title Line 1'),
                        TextInput::make('hero_title_italic')->label('Hero Title Italic'),
                        Textarea::make('hero_desc')->label('Hero Description')->rows(3),
                    ]),

                Section::make('Introduction')
                    ->schema([
                        Textarea::make('intro_quote')->label('Intro Quote')->rows(2),
                        Textarea::make('intro_note')->label('Intro Note Paragraph')->rows(3),
                        TextInput::make('transfer_methods')->label('Transfer Methods Heading'),
                    ]),

                Section::make('Bank Accounts')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Section::make('Nepal Account')
                            ->schema([
                                TextInput::make('nepal_country')->label('Country Label'),
                                TextInput::make('nepal_acc_name')->label('Account Name'),
                                TextInput::make('nepal_bank_name')->label('Bank Name'),
                                TextInput::make('nepal_acc_num')->label('Account Number'),
                                TextInput::make('nepal_swift')->label('SWIFT Code'),
                                Textarea::make('nepal_address_val')->label('Bank Address')->rows(2),
                            ]),
                        Section::make('Switzerland Account')
                            ->schema([
                                TextInput::make('swiss_country')->label('Country Label'),
                                TextInput::make('swiss_holder')->label('Account Holder'),
                                TextInput::make('swiss_bank')->label('Bank Name'),
                                TextInput::make('swiss_iban')->label('IBAN'),
                                TextInput::make('swiss_acc_num')->label('Account Number'),
                                TextInput::make('swiss_swift')->label('SWIFT Code'),
                            ]),
                        Section::make('Germany Account')
                            ->schema([
                                TextInput::make('germany_country')->label('Country Label'),
                                TextInput::make('germany_assoc')->label('Association Name'),
                                TextInput::make('germany_bank')->label('Bank Name'),
                                TextInput::make('germany_iban')->label('IBAN'),
                                TextInput::make('germany_bic')->label('BIC Code'),
                            ]),
                        Section::make('Austria Representative')
                            ->schema([
                                TextInput::make('austria_country')->label('Country Label'),
                                TextInput::make('austria_rep')->label('Representative Name'),
                                TextInput::make('austria_rep_sub')->label('Representative Subtitle'),
                                TextInput::make('austria_email')->label('Email')->email(),
                                TextInput::make('austria_acc_name')->label('Account Name'),
                                TextInput::make('austria_iban')->label('IBAN'),
                                TextInput::make('austria_swift')->label('SWIFT Code'),
                            ]),
                    ]),

                Section::make('About BIA Foundation')
                    ->schema([
                        TextInput::make('about_title')->label('About Section Title'),
                        Textarea::make('about_p1')->label('Paragraph 1')->rows(3),
                        Textarea::make('about_p2')->label('Paragraph 2')->rows(3),
                    ]),

                Actions::make([
                    Action::make('saveDonationsSettings')
                        ->label('Save Donations Page Settings')
                        ->color('primary')
                        ->icon('heroicon-o-check')
                        ->action(fn () => $this->saveKeys([
                            'hero_label', 'hero_title', 'hero_title_italic', 'hero_desc',
                            'intro_quote', 'intro_note', 'transfer_methods',
                            'nepal_country', 'nepal_acc_name', 'nepal_bank_name', 'nepal_acc_num', 'nepal_swift', 'nepal_address_val',
                            'swiss_country', 'swiss_holder', 'swiss_bank', 'swiss_iban', 'swiss_acc_num', 'swiss_swift',
                            'germany_country', 'germany_assoc', 'germany_bank', 'germany_iban', 'germany_bic',
                            'austria_country', 'austria_rep', 'austria_rep_sub', 'austria_email', 'austria_acc_name', 'austria_iban', 'austria_swift',
                            'about_title', 'about_p1', 'about_p2',
                        ])),
                ]),
            ]);
    }
}
