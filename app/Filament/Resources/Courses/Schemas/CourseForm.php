<?php

namespace App\Filament\Resources\Courses\Schemas;

use App\Models\Course;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basics')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Web address: /courses/your-slug'),
                        TextInput::make('category')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g. Meditation, Philosophy, Bardo'),
                        Select::make('level')
                            ->options(Course::LEVELS)
                            ->default('all')
                            ->required(),
                        TextInput::make('instructor')
                            ->required()
                            ->maxLength(255)
                            ->default('Chogyal Rinpoche'),
                        Select::make('language')
                            ->label('Teaching language')
                            ->options(Course::LANGUAGES)
                            ->default('en')
                            ->required(),
                    ]),

                Section::make('Cover & summary')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image_path')
                            ->label('Cover image')
                            ->directory('courses')
                            ->disk('public')
                            ->image()
                            ->required()
                            ->helperText('Landscape image, about 1600 × 1000 px.'),
                        Textarea::make('excerpt')
                            ->label('Short description')
                            ->required()
                            ->rows(3)
                            ->maxLength(500)
                            ->helperText('One or two sentences, shown on the course card.'),
                        TextInput::make('intro_video_url')
                            ->label('Intro video (YouTube link)')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://www.youtube.com/watch?v=...'),
                    ]),

                Section::make('Course content')
                    ->columnSpanFull()
                    ->schema([
                        RichEditor::make('content')
                            ->label('Full description')
                            ->required()
                            ->helperText('Overview, what students will learn, the syllabus or lesson list, and any requirements.'),
                    ]),

                Section::make('Lessons & videos')
                    ->description('Add one entry per lesson, in teaching order (drag to reorder). Lessons marked "Free preview" play for every visitor; all other lessons are for subscribers only. If no lesson is marked free, the first lesson becomes the free preview automatically.')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('lessons')
                            ->hiddenLabel()
                            ->relationship()
                            ->orderColumn('sort_order')
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->cloneable()
                            ->columns(2)
                            ->addActionLabel('Add lesson')
                            ->defaultItems(0)
                            ->itemLabel(fn (array $state): ?string => trim(
                                ($state['title'] ?? 'New lesson') . (!empty($state['is_free']) ? '  ·  Free preview' : '  ·  Subscribers')
                            ))
                            ->schema([
                                TextInput::make('title')
                                    ->label('Lesson title')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('e.g. Lesson 1 – The breath of inner fire'),
                                TextInput::make('duration')
                                    ->maxLength(50)
                                    ->placeholder('e.g. 24:10'),
                                TextInput::make('video_url')
                                    ->label('Video link (YouTube or Vimeo)')
                                    ->required()
                                    ->url()
                                    ->maxLength(255)
                                    ->placeholder('https://vimeo.com/123456789 or https://youtu.be/...')
                                    ->helperText('For subscriber lessons use an Unlisted YouTube video or a Vimeo video restricted to your website, so the link cannot be found publicly.')
                                    ->rule(fn () => function (string $attribute, $value, \Closure $fail) {
                                        if ($value && !(new \App\Models\CourseLesson(['video_url' => $value]))->embed_url) {
                                            $fail('Please paste a YouTube or Vimeo video link.');
                                        }
                                    })
                                    ->columnSpanFull(),
                                Textarea::make('description')
                                    ->label('Short description (optional)')
                                    ->rows(2)
                                    ->maxLength(1000)
                                    ->columnSpanFull(),
                                Toggle::make('is_free')
                                    ->label('Free preview (anyone can watch)')
                                    ->default(false)
                                    ->live(),
                            ]),
                    ]),

                Section::make('Schedule & format')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('format')
                            ->options(Course::FORMATS)
                            ->default('online')
                            ->required()
                            ->live(),
                        TextInput::make('duration')
                            ->maxLength(255)
                            ->placeholder('e.g. 6 weeks, 3 days'),
                        DatePicker::make('start_date')
                            ->helperText('Leave empty for a self-paced course.'),
                        DatePicker::make('end_date')
                            ->afterOrEqual('start_date'),
                        TextInput::make('lessons_count')
                            ->label('Number of lessons')
                            ->numeric()
                            ->minValue(1)
                            ->helperText('Set automatically from the lessons above when you add any.'),
                        TextInput::make('schedule')
                            ->maxLength(255)
                            ->placeholder('e.g. Saturdays, 10:00–12:00 (Nepal time)'),
                        TextInput::make('location')
                            ->maxLength(255)
                            ->placeholder('e.g. Kathmandu, Nepal')
                            ->visible(fn ($get) => in_array($get('format'), ['in_person', 'hybrid']))
                            ->columnSpanFull(),
                    ]),

                Section::make('Enrolment')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('price')
                            ->numeric()
                            ->minValue(0)
                            ->default(9.99)
                            ->helperText('Catalogue price is 9.99 USD. Leave empty for a free course.'),
                        Select::make('currency')
                            ->options(['USD' => 'USD', 'EUR' => 'EUR', 'CHF' => 'CHF', 'NPR' => 'NPR', 'CNY' => 'CNY', 'HKD' => 'HKD', 'INR' => 'INR'])
                            ->default('USD')
                            ->required(),
                        TextInput::make('access_days')
                            ->label('Access period (days)')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->placeholder('Lifetime')
                            ->helperText('Empty = lifetime access. E.g. 365 = buyers can watch for one year. Applies to new purchases.'),
                        TextInput::make('enrollment_url')
                            ->label('Registration link')
                            ->url()
                            ->maxLength(255)
                            ->helperText('Where the Enrol button goes. Empty = Contact page.'),
                    ]),

                Section::make('Catalogue & delivery')
                    ->description('For the $9.99 micro-course catalogue: the PDF that buyers download, when the course opens, and the keyword for social media.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('workbook_path')
                            ->label('PDF workbook / practice guide')
                            ->disk('local')
                            ->directory('course-workbooks')
                            ->visibility('private')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(30 * 1024)
                            ->helperText('Only buyers can download it (course page, "My courses" and the purchase email). It is never public. Max 30 MB.')
                            ->columnSpanFull(),
                        TextInput::make('workbook_label')
                            ->label('What the PDF is')
                            ->maxLength(100)
                            ->placeholder('e.g. 8-page PDF practice guide')
                            ->helperText('Shown on the course card: "4 lessons · 15 min + 8-page PDF practice guide".'),
                        DatePicker::make('release_date')
                            ->label('Opens on')
                            ->helperText('Leave empty to sell now. A future date shows the course as "Coming soon" and opens sales on that day.'),
                        TextInput::make('social_keyword')
                            ->label('Social keyword')
                            ->maxLength(40)
                            ->placeholder('e.g. TUMMO')
                            ->regex('/^[A-Za-z0-9 ]+$/')
                            ->unique(ignoreRecord: true)
                            ->dehydrateStateUsing(fn (?string $state) => $state === null ? null : strtoupper(str_replace(' ', '', $state)))
                            ->helperText(fn (?Course $record) => 'For "comment TUMMO" posts and bio links. Short link: '
                                . url('/c/' . strtolower($record?->social_keyword ?: 'keyword'))),
                    ]),

                Section::make('Visibility')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Toggle::make('is_featured')
                            ->label('Featured (shown large at the top of the Courses page)')
                            ->default(false),
                        Toggle::make('is_active')
                            ->label('Active (visible on the website)')
                            ->default(true),
                    ]),
            ]);
    }
}
