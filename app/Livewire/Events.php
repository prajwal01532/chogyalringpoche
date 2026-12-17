<?php

namespace App\Livewire;

use App\Models\Event;
use Livewire\Component;

class Events extends Component
{
    /** Currently selected filter pill */
    public string $activeFilter = 'All';

    public function setFilter(string $filter): void
    {
        $this->activeFilter = $filter;
    }

    public function render()
    {
        $query = Event::where('is_active', true)->orderBy('event_date');

        if ($this->activeFilter !== 'All') {
            $query->where('category', strtolower($this->activeFilter));
        }

        $events = $query->get();

        // Separate into upcoming and past for display on the events page
        $upcomingEvents = $events->filter(fn($e) => $e->event_date->greaterThanOrEqualTo(now()->startOfDay()));
        $pastEvents     = $events->filter(fn($e) => $e->event_date->lessThan(now()->startOfDay()));

        $filters = ['All', 'Retreat', 'Yoga', 'Seminar'];

        $settings = \App\Models\SiteContent::getAllSettings();

        return view('livewire.events', [
            'upcomingEvents' => $upcomingEvents,
            'pastEvents'     => $pastEvents,
            'filters'        => $filters,
            'activeFilter'   => $this->activeFilter,
            'settings'       => $settings,
        ])->layout('components.layouts.app', [
            'title' => 'Teachings & Events Calendar - Chogyal Rinpoche',
            'description' => 'Join upcoming retreats, seminars, workshops, and meditation teachings with Chogyal Rinpoche. Keep track of global spiritual events.',
        ]);
    }
}
