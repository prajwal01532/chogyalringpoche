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

class ManageHomeContent extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static string|\UnitEnum|null $navigationGroup = 'Site Content';

    protected static ?string $navigationLabel = 'Home Page Settings';

    protected static ?string $title = 'Home Page Settings';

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
                        'section' => 'home',
                        'type' => 'text',
                    ]
                );
            }
        }

        Notification::make()
            ->title('Home settings saved successfully!')
            ->success()
            ->send();
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->statePath('data')
            ->schema([
                Section::make('Hero Banner')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        TextInput::make('hero_subtitle')
                            ->label('Subtitle'),
                        Textarea::make('hero_title')
                            ->label('Headline')
                            ->rows(3),
                        Textarea::make('hero_quote')
                            ->label('Quote')
                            ->rows(3),
                        TextInput::make('hero_quote_author')
                            ->label('Quote Author'),
                        FileUpload::make('hero_image')
                            ->label('Hero Image')
                            ->directory('images')
                            ->disk('public')
                            ->visibility('public')
                            ->image(),
                        Section::make('Call to Action (Primary)')
                            ->schema([
                                TextInput::make('hero_cta1_text')->label('Button Text'),
                                TextInput::make('hero_cta1_url')->label('Button URL'),
                            ])->columns(2),
                        Section::make('Call to Action (Secondary)')
                            ->schema([
                                TextInput::make('hero_cta2_text')->label('Button Text'),
                                TextInput::make('hero_cta2_url')->label('Button URL'),
                            ])->columns(2),
                    ]),

                Section::make('Biography (Life Dedicated)')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        TextInput::make('life_service_label')
                            ->label('Label'),
                        Textarea::make('life_service_title')
                            ->label('Heading')
                            ->rows(2),
                        Textarea::make('life_service_paragraph_1')
                            ->label('Paragraph 1')
                            ->rows(4),
                        Textarea::make('life_service_paragraph_2')
                            ->label('Paragraph 2')
                            ->rows(4),
                        Textarea::make('life_service_quote')
                            ->label('Quote')
                            ->rows(3),
                        TextInput::make('life_service_quote_author')
                            ->label('Quote Author'),
                        FileUpload::make('life_service_image')
                            ->label('Biography Image')
                            ->directory('images')
                            ->disk('public')
                            ->visibility('public')
                            ->image(),
                        Section::make('Learn More Button')
                            ->schema([
                                TextInput::make('life_service_learn_more_text')->label('Button Text'),
                                TextInput::make('life_service_learn_more_url')->label('Button URL'),
                            ])->columns(2),
                    ]),

                Section::make('Guidance Section')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        TextInput::make('guidance_label')
                            ->label('Section Label')
                            ->default('WAYS OF PRACTICE'),
                        TextInput::make('guidance_heading')
                            ->label('Heading')
                            ->default('Guidance for Everyday Life'),
                        Textarea::make('guidance_desc')
                            ->label('Description')
                            ->rows(3),
                        Section::make('Sidebar Quote')
                            ->schema([
                                Textarea::make('guidance_quote')
                                    ->label('Quote Text')
                                    ->rows(3),
                                TextInput::make('guidance_quote_author')
                                    ->label('Quote Author'),
                            ]),
                    ]),

                Section::make('Compassion in Action')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        TextInput::make('compassion_title')
                            ->label('Main Title')
                            ->default('Compassion in Action.'),
                        TextInput::make('compassion_subtitle')
                            ->label('Italic Subtitle')
                            ->default('Lives Transformed.'),
                        Textarea::make('compassion_desc')
                            ->label('Description Paragraph')
                            ->rows(3),
                        Section::make('Explore Link')
                            ->schema([
                                TextInput::make('compassion_link_text')
                                    ->label('Link Text')
                                    ->default('EXPLORE OUR IMPACT'),
                                TextInput::make('compassion_link_url')
                                    ->label('Link URL')
                                    ->default('#impact'),
                            ])->columns(2),
                    ]),

                Section::make('Home Events Summary Section')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        TextInput::make('events_label')
                            ->label('Heading Line 1')
                            ->default('Upcoming'),
                        TextInput::make('events_heading_line2')
                            ->label('Heading Line 2')
                            ->default('Sessions and'),
                        TextInput::make('events_heading_highlight')
                            ->label('Heading Highlight Word (shown in orange)')
                            ->default('Events'),
                        Textarea::make('events_subtext')
                            ->label('Subtext Paragraph')
                            ->rows(3),
                        Section::make('View All Button')
                            ->schema([
                                TextInput::make('events_button_text')
                                    ->label('Button Text')
                                    ->default('View All Events →'),
                                TextInput::make('events_button_url')
                                    ->label('Button URL')
                                    ->default('#events'),
                            ])->columns(2),
                    ]),

                Section::make('Dive Deeper Banner')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Textarea::make('dive_banner_text')
                            ->label('Banner Text')
                            ->rows(3)
                            ->default('Dive deeper into a timeless collection of wisdom for the heart and mind'),
                        Section::make('Button')
                            ->schema([
                                TextInput::make('dive_banner_button_text')
                                    ->label('Button Text')
                                    ->default('Explore All Content'),
                                TextInput::make('dive_banner_button_url')
                                    ->label('Button URL')
                                    ->default('#explore'),
                            ])->columns(2),
                    ]),

                Section::make('Quotes Section')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Section::make('Think Freely Quote')
                            ->schema([
                                Textarea::make('quote_think_freely')
                                    ->label('Quote Content (Line-by-line)')
                                    ->rows(3),
                                TextInput::make('quote_think_freely_author')
                                    ->label('Author'),
                                FileUpload::make('quote_think_freely_image')
                                    ->label('Background Image')
                                    ->directory('images')
                                    ->disk('public')
                                    ->visibility('public')
                                    ->image(),
                            ]),
                        Section::make('Question Everything Quote')
                            ->schema([
                                TextInput::make('quote_question_everything_title')
                                    ->label('Title'),
                                TextInput::make('quote_question_everything_line2')
                                    ->label('Line 2'),
                                TextInput::make('quote_question_everything_line3')
                                    ->label('Line 3'),
                                TextInput::make('quote_question_everything_author')
                                    ->label('Author'),
                                FileUpload::make('quote_question_everything_image')
                                    ->label('Background Image')
                                    ->directory('images')
                                    ->disk('public')
                                    ->visibility('public')
                                    ->image(),
                            ]),
                    ]),

                Section::make('Stay Connected')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        TextInput::make('newsletter_heading')
                            ->label('Section Heading')
                            ->default('Stay Connected'),
                        Textarea::make('newsletter_subheading')
                            ->label('Tagline / Subheading')
                            ->rows(2)
                            ->default('Walk the path with us, wherever you are.'),
                        TextInput::make('newsletter_button_text')
                            ->label('Subscribe Button Text')
                            ->default('JOIN THE JOURNEY'),
                        TextInput::make('newsletter_disclaimer')
                            ->label('Disclaimer Text')
                            ->default('Only thoughtful updates. No clutter.'),
                        Section::make('Social Links')
                            ->schema([
                                TextInput::make('social_youtube')
                                    ->label('YouTube URL')
                                    ->url(),
                                TextInput::make('social_facebook')
                                    ->label('Facebook URL')
                                    ->url(),
                            ])->columns(2),
                    ]),

                Section::make('Footer')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        TextInput::make('footer_heading')
                            ->label('Footer Heading'),
                        Textarea::make('footer_text')
                            ->label('Footer Text')
                            ->rows(3),
                    ]),

                Actions::make([
                    Action::make('saveHomeSettings')
                        ->label('Save Home Page Settings')
                        ->color('primary')
                        ->icon('heroicon-o-check')
                        ->action(fn () => $this->saveKeys([
                            'hero_subtitle', 'hero_title', 'hero_quote', 'hero_quote_author',
                            'hero_image', 'hero_cta1_text', 'hero_cta1_url', 'hero_cta2_text', 'hero_cta2_url',
                            'life_service_label', 'life_service_title', 'life_service_paragraph_1', 'life_service_paragraph_2',
                            'life_service_quote', 'life_service_quote_author', 'life_service_image', 'life_service_learn_more_text',
                            'life_service_learn_more_url', 'guidance_label', 'guidance_heading', 'guidance_desc',
                            'guidance_quote', 'guidance_quote_author', 'compassion_title', 'compassion_subtitle', 'compassion_desc',
                            'compassion_link_text', 'compassion_link_url', 'events_label', 'events_heading_line2', 'events_heading_highlight',
                            'events_subtext', 'events_button_text', 'events_button_url', 'dive_banner_text', 'dive_banner_button_text',
                            'dive_banner_button_url', 'quote_think_freely', 'quote_think_freely_author', 'quote_think_freely_image',
                            'quote_question_everything_title', 'quote_question_everything_line2', 'quote_question_everything_line3',
                            'quote_question_everything_author', 'quote_question_everything_image', 'newsletter_heading', 'newsletter_subheading',
                            'newsletter_button_text', 'newsletter_disclaimer', 'social_youtube', 'social_facebook',
                            'footer_heading', 'footer_text',
                        ])),
                ]),
            ]);
    }
}
