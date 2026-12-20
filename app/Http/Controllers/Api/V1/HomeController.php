<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\TranslationHelper;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GuidanceCard;
use App\Models\Initiative;
use App\Models\SiteContent;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Home page + footer for the React frontend.
 * Mirrors app/Livewire/Components/Hero.php + livewire/components/hero.blade.php
 * and app/Livewire/Components/Footer.php + livewire/components/footer.blade.php.
 */
class HomeController extends Controller
{
    /** Same months map as Hero::render() */
    private const MONTHS = [
        'January' => 1, 'February' => 2, 'March' => 3, 'April' => 4, 'May' => 5, 'June' => 6,
        'July' => 7, 'August' => 8, 'September' => 9, 'October' => 10, 'November' => 11, 'December' => 12,
    ];

    /** Strings the hero view passes through its $t() closure (Wisdom Library). */
    private const WISDOM_TEXTS = [
        'Wisdom', 'Library',
        'Explore recent talks, reflections, and teachings to guide your everyday life.',
        'Wisdom is not just heard. It is lived, shared, and remembered.',
        'Video', 'Articles', 'Audio',
        'The Art of Inner Peace',
        'A talk on cultivating stillness, clarity, and compassion in the midst of everyday life',
        'min', 'Pharping', 'Talk',
        'From Stressful to Mindful', 'TALK', 'From Stressful to Mindful: 3 Simple Practices', 'WATCH',
        'Finding Happiness in Worries', 'ARTICLE', '10 Root Downfalls You Have Never Heard Of', 'READ',
        'Compassion in Everyday Choices', 'AUDIO', 'LISTEN',
    ];

    /** The hero view's $getSetting closure. */
    private function heroGetSetting(array $settings): \Closure
    {
        return function ($key, $default = null) use ($settings) {
            $transKey = "site.home.{$key}";
            $val = $settings[$key] ?? null;

            if (empty($val)) {
                $val = $default;
            }

            if (is_string($val) && preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $val)) {
                if (str_starts_with($val, 'http://') || str_starts_with($val, 'https://') || str_starts_with($val, '//')) {
                    return $val;
                }
                $clean = ltrim($val, '/');
                if (str_starts_with($clean, 'storage/')) {
                    return asset($clean);
                }
                if (file_exists(public_path($clean))) {
                    return asset($clean);
                }

                return asset('storage/'.$clean);
            }

            if (App::getLocale() !== 'en') {
                if (Lang::has($transKey)) {
                    return __($transKey);
                }
                if (is_string($val) && ! empty(trim($val)) && ! filter_var($val, FILTER_VALIDATE_URL)) {
                    return TranslationHelper::translate($val, App::getLocale());
                }
            }

            return $val;
        };
    }

    public function home(Request $request)
    {
        $settings = SiteContent::getAllSettings();
        $g = $this->heroGetSetting($settings);

        // Hero title: split on the last word (italic orange), exactly like the view.
        $title = $g('hero_title', "Help others,\nLife is beautiful.");
        $lastSpacePos = strrpos(trim($title), ' ');
        $mainPart = $lastSpacePos !== false ? substr($title, 0, $lastSpacePos + 1) : '';
        $lastWord = $lastSpacePos !== false ? substr($title, $lastSpacePos + 1) : $title;

        $line2 = $g('quote_question_everything_line2', 'you will find your truth');
        $line2 = str_replace('find your truth', '<span style="color: #D87C2E; font-style: italic;">find your truth</span>', e($line2));
        $line2 = str_replace('找到自己的真理', '<span style="color: #D87C2E; font-style: italic;">找到自己的真理</span>', $line2);

        $s = [
            'hero_image' => $g('hero_image', asset('images/herosection.png')),
            'hero_subtitle' => $g('hero_subtitle', 'A LIFE OF COMPASSION AND WISDOM'),
            'hero_title_main' => $mainPart,
            'hero_title_last' => $lastWord,
            'hero_quote' => $g('hero_quote', 'Through wisdom, compassion and selfless action, we can create a more peaceful and meaningful world for all'),
            'hero_quote_author' => $g('hero_quote_author', 'Chogyal Rinpoche'),
            'hero_cta1_text' => $g('hero_cta1_text', 'VIEW EVENTS'),
            'hero_cta2_text' => $g('hero_cta2_text', 'WATCH VIDEOS'),

            'life_service_title' => $g('life_service_title', "A Life Dedicated to\nCompassion and Wisdom"),
            'life_service_paragraph_1' => $g('life_service_paragraph_1', "Chogyal Rinpoche's journey reflects a life shaped by early spiritual calling and years of disciplined practice."),
            'life_service_paragraph_2' => $g('life_service_paragraph_2', 'Rooted in the belief that all traditions seek the same essence of happiness, his work today extends beyond formal roles.'),
            'life_service_quote' => $g('life_service_quote', 'The purpose of life is not to chase happiness, but to become the reason for it in someone else life.'),
            'life_service_quote_author' => $g('life_service_quote_author', 'Chogyal Rinpoche'),
            'life_service_learn_more_text' => $g('life_service_learn_more_text', 'LEARN MORE ABOUT RINPOCHE'),
            'life_service_image' => $g('life_service_image', asset('images/2ded5d369ffc8d87f95f2fcc3db1f5671f209e3a.png')),

            'guidance_label' => $g('guidance_label', 'WAYS OF PRACTICE'),
            'guidance_heading' => $g('guidance_heading', 'Guidance for Everyday Life'),
            // HTML ({!! !!}); desktop and mobile have slightly different defaults
            'guidance_desc_html' => $g('guidance_desc', 'Simple practices and insights to help <br> you live with awareness, purpose, and peace.'),
            'guidance_desc_mobile_html' => $g('guidance_desc', 'Simple practices and insights to help<br>you live with awareness, purpose, and peace.'),
            'guidance_quote' => $g('guidance_quote', 'Wisdom is not just to be understood, but to be lived. In small ways, everyday.'),
            'guidance_quote_author' => $g('guidance_quote_author', 'Chogyal Rinpoche'),

            'quote_think_freely_image' => $g('quote_think_freely_image', asset('images/9840699796f683f4ba0fdc65009c78fab5ee08a5.png')),
            'quote_think_freely' => $g('quote_think_freely', "Think freely.\nQuestion what you believe.\nGo beyond your beliefs."),
            'quote_think_freely_author' => $g('quote_think_freely_author', 'Chogyal Rinpoche'),

            'compassion_title' => $g('compassion_title', 'Compassion in Action.'),
            'compassion_subtitle' => $g('compassion_subtitle', 'Lives Transformed.'),
            'compassion_desc' => $g('compassion_desc', 'From meditation and education to care and community these initiatives bring wisdom to life.'),
            'compassion_link_text' => $g('compassion_link_text', 'EXPLORE OUR IMPACT'),

            'events_label' => $g('events_label', 'Upcoming'),
            'events_heading_line2' => $g('events_heading_line2', 'Sessions and'),
            'events_heading_highlight' => $g('events_heading_highlight', 'Events'),
            'events_subtext' => $g('events_subtext', 'Explore upcoming retreats, sharings, and gatherings to deepen your practice and connection.'),
            'events_button_text' => $g('events_button_text', 'View All Events →'),

            'dive_banner_text' => $g('dive_banner_text', 'Dive deeper into a timeless collection of wisdom for the heart and mind'),
            'dive_banner_button_text' => $g('dive_banner_button_text', 'Explore All Content'),

            'newsletter_heading' => $g('newsletter_heading', 'Stay Connected'),
            'newsletter_subheading' => $g('newsletter_subheading', 'Walk the path with us, wherever you are.'),
            'newsletter_button_text' => $g('newsletter_button_text', 'JOIN THE JOURNEY'),
            'newsletter_disclaimer' => $g('newsletter_disclaimer', 'Only thoughtful updates. No clutter.'),
            'social_youtube' => $settings['social_youtube'] ?? '#',
            'social_facebook' => $settings['social_facebook'] ?? '#',

            'quote_question_everything_image' => $settings['quote_question_everything_image'] ?? asset('images/second.png'),
            'quote_question_everything_title' => $g('quote_question_everything_title', 'Question Everything!'),
            'quote_question_everything_line2_html' => $line2,
            'quote_question_everything_line3' => $g('quote_question_everything_line3', 'and then live it'),
            'quote_question_everything_author' => $g('quote_question_everything_author', 'Chogyal Rinpoche'),
        ];

        // Guidance cards (with the fallback list and per-index translation overrides)
        $guidanceCards = GuidanceCard::orderBy('sort_order')->get();
        $displayCards = $guidanceCards->count() > 0 ? $guidanceCards : collect([
            (object) ['image_url' => null, 'title' => 'Mindful Presence',       'description' => 'Learn to anchor yourself in the present moment through simple breathing and awareness practices.'],
            (object) ['image_url' => null, 'title' => 'Compassionate Action',   'description' => 'Discover how to embody kindness in your everyday interactions and daily decisions.'],
            (object) ['image_url' => null, 'title' => 'Inner Stillness',        'description' => 'Cultivate a space of calm within yourself that steadily guides your responses to life.'],
            (object) ['image_url' => null, 'title' => 'Walking the Path',       'description' => 'Practical wisdom for integrating spiritual practice into your daily routine with ease.'],
        ]);
        $cards = $displayCards->values()->map(function ($card, $index) {
            $cardTitleKey = "site.home.guidance_cards.{$index}.title";
            $cardDescKey = "site.home.guidance_cards.{$index}.description";

            return [
                'image_url' => $card->image_url ?: null,
                'title' => Lang::has($cardTitleKey) ? __($cardTitleKey) : $card->title,
                'description' => Lang::has($cardDescKey) ? __($cardDescKey) : $card->description,
            ];
        })->all();

        // Initiatives
        $featuredInitiative = Initiative::where('is_featured', true)->first();
        $featured = null;
        if ($featuredInitiative) {
            $featTitleKey = 'site.home.initiatives.featured.title';
            $featDescKey = 'site.home.initiatives.featured.description';
            $featTitle = Lang::has($featTitleKey) ? __($featTitleKey) : $featuredInitiative->title;
            $featured = [
                'title' => $featTitle,
                'title_upper' => strtoupper((string) $featTitle),
                'description' => Lang::has($featDescKey) ? __($featDescKey) : $featuredInitiative->description,
                'image_url' => $featuredInitiative->image_url ?: null,
                'url' => '/project/bia-institute',
            ];
        }

        $initiatives = Initiative::where('is_featured', false)->orderBy('sort_order')->get()
            ->values()->map(function ($initiative, $index) {
                $initTitleKey = "site.home.initiatives.item_{$index}.title";
                $initDescKey = "site.home.initiatives.item_{$index}.description";
                $titleLower = strtolower($initiative->title ?? '');
                $url = match (true) {
                    str_contains($titleLower, 'sertshang') => '/project/sertshang-home',
                    str_contains($titleLower, 'repa') => '/project/rural-education-support',
                    str_contains($titleLower, 'buddhist') || str_contains($titleLower, 'nba') || str_contains($titleLower, 'association') => '/project/bodhisattva-school',
                    str_contains($titleLower, 'bia') => '/project/bia-institute',
                    default => '/project',
                };

                return [
                    'title' => Lang::has($initTitleKey) ? __($initTitleKey) : $initiative->title,
                    'description' => Lang::has($initDescKey) ? __($initDescKey) : $initiative->description,
                    'image_url' => $initiative->image_url ?: null,
                    'url' => $url,
                ];
            })->all();

        // The view's $t() closure for the Wisdom Library texts
        $locale = App::getLocale();
        $wisdom = [];
        foreach (self::WISDOM_TEXTS as $text) {
            $wisdom[$text] = $locale !== 'en' ? TranslationHelper::translate($text, $locale) : $text;
        }

        return response()->json([
            'settings' => $s,
            'guidance_cards' => $cards,
            'featured_initiative' => $featured,
            'initiatives' => $initiatives,
            'wisdom' => $wisdom,
            'events' => $this->eventsPayload('all', 'all', 2),
        ]);
    }

    /** GET /home/events?category=&month=&limit= — Hero::render() events query. */
    public function events(Request $request)
    {
        $category = strtolower((string) $request->query('category', 'all')) ?: 'all';
        $month = (string) $request->query('month', 'all') ?: 'all';
        $limit = max(1, min(500, (int) $request->query('limit', 2)));

        return response()->json($this->eventsPayload($category, $month, $limit));
    }

    private function eventsPayload(string $category, string $month, int $limit): array
    {
        $eventsQuery = Event::where('is_active', true);

        if ($category !== 'all') {
            $eventsQuery->where('category', strtolower($category));
        }

        if ($month !== 'all' && isset(self::MONTHS[$month])) {
            $eventsQuery->whereMonth('event_date', self::MONTHS[$month]);
        }

        $total = (clone $eventsQuery)->count();
        $events = $eventsQuery->orderBy('event_date')->take($limit)->get();

        $items = $events->map(function ($event) {
            $slug = Str::slug($event->title);
            $eventTitleKey = "site.home.events.{$slug}.title";
            $eventDescKey = "site.home.events.{$slug}.description";

            return [
                'id' => $event->id,
                'slug' => $slug,
                'url' => '/events/'.$slug,
                'title' => Lang::has($eventTitleKey) ? __($eventTitleKey) : $event->title,
                'description' => Lang::has($eventDescKey) ? __($eventDescKey) : $event->description,
                'location' => $event->location,
                'category' => ucfirst((string) $event->category),
                'day' => $event->event_date?->format('D'),
                'date' => $event->event_date?->format('d'),
                'image_url' => $event->image_url ?: null,
            ];
        })->all();

        return [
            'items' => $items,
            'total' => $total,
            'has_more' => $total > count($items),
            'category' => $category,
            'month' => $month,
            'limit' => $limit,
        ];
    }

    /** POST /subscribe — Hero::subscribe() */
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->only('email'), [
            'email' => 'required|email|max:255',
        ], [
            'email.required' => __('Please enter your email address.'),
            'email.email' => __('Please enter a valid email address.'),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $cleanedEmail = strtolower(trim($request->input('email')));
        Subscriber::firstOrCreate(['email' => $cleanedEmail]);

        return response()->json([
            'subscribed' => true,
            'message' => __('Thank you for subscribing! Walk the path with us.'),
        ]);
    }

    /** GET /pages/footer — footer.blade.php's $getSetting + social links. */
    public function footer()
    {
        $settings = SiteContent::getAllSettings();
        $getSetting = function ($key, $default = null) use ($settings) {
            $transKey = "site.home.{$key}";
            if (App::getLocale() === 'zh' && Lang::has($transKey)) {
                return __($transKey);
            }

            return $settings[$key] ?? $default;
        };

        return response()->json([
            'footer_heading' => $getSetting('footer_heading', 'Walking the path together'),
            'footer_text' => $getSetting('footer_text', 'Through wisdom and compassion in action, we aspire to create a more mindful, kind and awakened world.'),
            'social_youtube' => ! empty($settings['social_youtube']) ? $settings['social_youtube'] : 'https://www.youtube.com/@ChogyalRinpoche',
            'social_facebook' => ! empty($settings['social_facebook']) ? $settings['social_facebook'] : 'https://www.facebook.com/ChogyalRinpocheOfficial',
        ]);
    }
}
