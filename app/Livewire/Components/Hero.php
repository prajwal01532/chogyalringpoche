<?php

namespace App\Livewire\Components;

use App\Models\Event;
use App\Models\GuidanceCard;
use App\Models\Initiative;
use App\Models\SiteContent;
use App\Models\WisdomItem;
use App\Models\Subscriber;
use Livewire\Component;

class Hero extends Component
{
    public string $email = '';
    public bool $subscribed = false;
    public string $subscribeMessage = '';
    public string $selectedCategory = 'all';
    public string $selectedMonth = 'all';
    public int $eventsLimit = 2;

    public function loadMoreEvents(): void
    {
        $this->eventsLimit += 5;
    }

    public function setCategory(string $category): void
    {
        $this->selectedCategory = strtolower($category);
        $this->eventsLimit = 2;
    }

    public function setMonth(string $month): void
    {
        $this->selectedMonth = $month;
        $this->eventsLimit = 2;
    }

    public function subscribe(): void
    {
        $this->validate([
            'email' => 'required|email|max:255',
        ], [
            'email.required' => __('Please enter your email address.'),
            'email.email' => __('Please enter a valid email address.'),
        ]);

        $cleanedEmail = strtolower(trim($this->email));

        $subscriber = Subscriber::firstOrCreate(['email' => $cleanedEmail]);

        $this->subscribed = true;
        $this->subscribeMessage = __('Thank you for subscribing! Walk the path with us.');
        $this->email = '';
    }

    public function render()
    {
        $settings = SiteContent::getAllSettings();

        $eventsQuery = Event::where('is_active', true);

        if ($this->selectedCategory !== 'all') {
            $eventsQuery->where('category', strtolower($this->selectedCategory));
        }

        $monthsMap = [
            'January'   => 1,
            'February'  => 2,
            'March'     => 3,
            'April'     => 4,
            'May'       => 5,
            'June'      => 6,
            'July'      => 7,
            'August'    => 8,
            'September' => 9,
            'October'   => 10,
            'November'  => 11,
            'December'  => 12,
        ];

        if ($this->selectedMonth !== 'all' && isset($monthsMap[$this->selectedMonth])) {
            $eventsQuery->whereMonth('event_date', $monthsMap[$this->selectedMonth]);
        }

        $totalEventsCount = (clone $eventsQuery)->count();
        $events = $eventsQuery->orderBy('event_date')->take($this->eventsLimit)->get();

        $guidanceCards = GuidanceCard::orderBy('sort_order')->get();

        $featuredWisdom = WisdomItem::where('is_featured', true)->first();
        $wisdomItems    = WisdomItem::where('is_featured', false)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        $featuredInitiative = Initiative::where('is_featured', true)->first();
        $initiatives        = Initiative::where('is_featured', false)
            ->orderBy('sort_order')
            ->get();

        return view('livewire.components.hero', compact(
            'settings',
            'events',
            'totalEventsCount',
            'guidanceCards',
            'featuredWisdom',
            'wisdomItems',
            'featuredInitiative',
            'initiatives'
        ));
    }
}
