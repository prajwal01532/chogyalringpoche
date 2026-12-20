<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\TranslationHelper;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

/** resources/views/livewire/events.blade.php (+ App\Livewire\Events) and event-detail.blade.php (+ its route closure). */
class EventController extends Controller
{
    private const TEXT_KEYS = [
        'hero_title', 'hero_title_italic', 'hero_desc', 'next_teaching', 'view_details',
        'upcoming', 'no_events', 'past',
        'cant_travel', 'cant_travel_desc', 'book_webcast', 'recorded_desc',
        'participation_impact', 'impact_title', 'impact_desc', 'learn_project',
        'quote', 'quote_author',
    ];

    public function index(Request $request)
    {
        $activeFilter = (string) ($request->query('filter') ?: 'All');

        $query = Event::where('is_active', true)->orderBy('event_date');
        if ($activeFilter !== 'All') {
            $query->where('category', strtolower($activeFilter));
        }
        $events = $query->get();

        $upcomingEvents = $events->filter(fn ($e) => $e->event_date->greaterThanOrEqualTo(now()->startOfDay()))->values();
        $pastEvents = $events->filter(fn ($e) => $e->event_date->lessThan(now()->startOfDay()))->values();

        $filters = ['All', 'Retreat', 'Yoga', 'Seminar'];
        $settings = SiteContent::getAllSettings();

        $getSetting = function ($key, $default = null) use ($settings) {
            $transKey = "site.events_page.{$key}";
            if (App::getLocale() !== 'en') {
                if (Lang::has($transKey)) {
                    return __($transKey);
                }
                $value = $settings[$key] ?? $default;
                if (is_string($value) && ! empty(trim($value)) && ! filter_var($value, FILTER_VALIDATE_URL) && ! preg_match('/\.(jpg|jpeg|png|gif|webp|svg|pdf)$/i', $value)) {
                    return TranslationHelper::translate($value, App::getLocale());
                }

                return $value;
            }

            return $settings[$key] ?? $default;
        };

        $texts = [];
        foreach (self::TEXT_KEYS as $key) {
            $texts[$key] = $getSetting($key, __('site.events_page.'.$key));
        }

        $featured = $upcomingEvents->first() ?? $pastEvents->first();

        return response()->json([
            'title' => 'Teachings & Events Calendar - Chogyal Rinpoche',
            'description' => 'Join upcoming retreats, seminars, workshops, and meditation teachings with Chogyal Rinpoche. Keep track of global spiritual events.',
            'filters' => $filters,
            'active_filter' => $activeFilter,
            'texts' => $texts,
            'featured' => $featured ? [
                'title' => $featured->title,
                'image_url' => $featured->image_url ?: asset('images/meditation-practice.png'),
                'label' => $upcomingEvents->first() ? $texts['next_teaching'] : 'Featured Event',
                'date' => $featured->event_date->translatedFormat('D, d M Y'),
                'location' => $featured->location,
                'url' => $this->eventUrl($featured),
            ] : null,
            'upcoming' => $upcomingEvents->map(fn ($e) => $this->card($e)),
            'past' => $pastEvents->map(fn ($e) => $this->card($e)),
        ]);
    }

    private function card(Event $e): array
    {
        return [
            'id' => $e->id,
            'title' => $e->title,
            'description' => $e->description,
            'location' => $e->location,
            'category' => strtolower((string) $e->category),
            'image_url' => $e->image_url,
            'day' => $e->event_date->translatedFormat('l'),
            'date' => $e->event_date->translatedFormat('d M Y'),
            'url' => $this->eventUrl($e),
        ];
    }

    /** $event->link unless empty / '#', else route('events.show', Str::slug($event->title)) — as a React path. */
    private function eventUrl(Event $e): string
    {
        if ($e->link && $e->link !== '#') {
            return $e->link;
        }

        return '/events/'.Str::slug($e->title);
    }

    public function show(string $slug)
    {
        $events = config('events', []);
        $isString = false;
        if (array_key_exists($slug, $events)) {
            $data = $events[$slug];
            $event = (object) [
                'title' => $data['title'],
                'description' => is_array($data['content'] ?? null) ? implode("\n\n", $data['content']) : ($data['excerpt'] ?? ''),
                'event_date' => $data['date'] ?? now()->format('Y-m-d'),
                'location' => $data['details']['Location'] ?? 'Kathmandu, Nepal',
                'category' => $data['category'] ?? 'Event',
                'image_url' => ! empty($data['image']) ? asset($data['image']) : asset('images/meditation-practice.png'),
                'link' => '#',
                'details' => $data['details'] ?? [],
            ];
        } else {
            $dbEvent = Event::where('id', $slug)->orWhere('title', 'LIKE', '%'.str_replace('-', '%', $slug).'%')->first();
            if ($dbEvent) {
                $event = $dbEvent;
            } else {
                $event = (object) [
                    'title' => ucwords(str_replace('-', ' ', $slug)),
                    'description' => 'Join Chogyal Rinpoche for teachings, retreats, and community gatherings designed to cultivate awareness and compassion.',
                    'event_date' => now(),
                    'location' => 'Kathmandu, Nepal',
                    'category' => 'Teaching',
                    'image_url' => asset('images/meditation-practice.png'),
                    'link' => '#',
                    'details' => [],
                ];
            }
        }

        $date = $event->event_date;
        $details = (! empty($event->details) && is_array($event->details)) ? $event->details : [];

        return response()->json([
            'title' => $event->title,
            'description' => $event->description ?? '',
            'event' => [
                'title' => $event->title,
                'description' => $event->description,
                'location' => $event->location,
                'category_label' => ucfirst($event->category ?? 'Event'),
                'category' => ucfirst((string) $event->category),
                'image_url' => $event->image_url,
                // hero: 'l, d F Y'; sidebar: 'd M Y' (config events keep their date string as written)
                'date_long' => is_string($date) ? $date : $date->translatedFormat('l, d F Y'),
                'date_short' => is_string($date) ? $date : $date->translatedFormat('d M Y'),
                'details' => collect($details)->map(fn ($v, $k) => ['label' => (string) $k, 'value' => $v])->values(),
            ],
        ]);
    }
}
