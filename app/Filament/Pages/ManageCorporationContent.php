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

class ManageCorporationContent extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static string|\UnitEnum|null $navigationGroup = 'Site Content';

    protected static ?string $navigationLabel = 'Corporation Page Settings';

    protected static ?string $title = 'Corporation Page Settings';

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
            ->title('Corporation settings saved successfully!')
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

                Section::make('Collaboration Intro')
                    ->schema([
                        TextInput::make('collab_label')->label('Collaboration Label'),
                        TextInput::make('collab_title')->label('Collaboration Title Line 1'),
                        TextInput::make('collab_title_italic')->label('Collaboration Title Italic'),
                        Textarea::make('collab_desc')->label('Collaboration Description')->rows(3),
                    ]),

                Section::make('Pathways Cards')
                    ->schema([
                        Section::make('CSR Partnerships')
                            ->schema([
                                TextInput::make('pathway_csr_title')->label('Title'),
                                Textarea::make('pathway_csr_desc')->label('Description')->rows(2),
                            ]),
                        Section::make('Ethical Gifting')
                            ->schema([
                                TextInput::make('pathway_gifting_title')->label('Title'),
                                Textarea::make('pathway_gifting_desc')->label('Description')->rows(2),
                            ]),
                        Section::make('Solidarity Products')
                            ->schema([
                                TextInput::make('pathway_solidarity_title')->label('Title'),
                                Textarea::make('pathway_solidarity_desc')->label('Description')->rows(2),
                            ]),
                        Section::make('Employee Engagement')
                            ->schema([
                                TextInput::make('pathway_employee_title')->label('Title'),
                                Textarea::make('pathway_employee_desc')->label('Description')->rows(2),
                            ]),
                    ]),

                Section::make('BIA Cafe Feature')
                    ->schema([
                        FileUpload::make('cafe_image')
                            ->label('Cafe Image')
                            ->directory('images')
                            ->disk('public')
                            ->image(),
                        TextInput::make('cafe_location_val')->label('Cafe Location coordinates/value'),
                        TextInput::make('cafe_location_label')->label('Cafe Location Label'),
                        TextInput::make('cafe_label')->label('Cafe Label'),
                        TextInput::make('cafe_title')->label('Cafe Title Line 1'),
                        TextInput::make('cafe_title_italic')->label('Cafe Title Italic'),
                        Textarea::make('cafe_desc_p1')->label('Cafe Description Paragraph 1')->rows(3),
                        Textarea::make('cafe_desc_p2')->label('Cafe Description Paragraph 2')->rows(3),
                        TextInput::make('cafe_instagram')->label('Cafe Instagram URL')->url(),
                        TextInput::make('cafe_facebook')->label('Cafe Facebook URL')->url(),
                    ]),

                Section::make('Call to Action')
                    ->schema([
                        TextInput::make('cta_title')->label('CTA Title'),
                        Textarea::make('cta_desc')->label('CTA Description')->rows(2),
                        TextInput::make('cta_btn')->label('CTA Button Text'),
                    ]),

                Actions::make([
                    Action::make('saveCorporationSettings')
                        ->label('Save Corporation Page Settings')
                        ->color('primary')
                        ->icon('heroicon-o-check')
                        ->action(fn () => $this->saveKeys([
                            'hero_label', 'hero_title', 'hero_title_italic', 'hero_desc',
                            'collab_label', 'collab_title', 'collab_title_italic', 'collab_desc',
                            'pathway_csr_title', 'pathway_csr_desc',
                            'pathway_gifting_title', 'pathway_gifting_desc',
                            'pathway_solidarity_title', 'pathway_solidarity_desc',
                            'pathway_employee_title', 'pathway_employee_desc',
                            'cafe_image', 'cafe_location_val', 'cafe_location_label',
                            'cafe_label', 'cafe_title', 'cafe_title_italic', 'cafe_desc_p1', 'cafe_desc_p2', 'cafe_instagram', 'cafe_facebook',
                            'cta_title', 'cta_desc', 'cta_btn',
                        ])),
                ]),
            ]);
    }
}
