<?php

namespace App\Data;

class EventData
{
    /**
     * European Teaching Tour events.
     * Field reference:
     *  day         => weekday range shown above the date (e.g. "FRI-SUN", "DAILY", "SAT")
     *  dateRange   => the big number(s) (e.g. "24-26" or "07")
     *  month       => 3-letter month (e.g. "MAY")
     *  year        => 4-digit year
     *  type        => small orange label (e.g. "Featured Teaching", "Teaching", "Workshop")
     *  status      => pill text (e.g. "Open for Registration", "Limited Seats")
     *  statusColor => 'green' or 'amber'
     *  title       => event title
     *  desc        => optional one-line description
     *  meta        => optional line like "In-person & Webcast available"
     *  location    => city/venue line 1
     *  venue       => venue line 2
     *  wide        => true = wider card in the top grid row
     */
    public static function europeanEvents(): array
    {
        return [
            [
                'id' => 'euro_1',
                'day' => 'FRI-SUN',
                'dateRange' => '24-26',
                'month' => 'MAY',
                'year' => '2025',
                'type' => 'Featured Event',
                'status' => 'Open for Registration',
                'statusColor' => 'green',
                'title' => 'The Heart of Humanism: Compassion in Action',
                'desc' => 'An international gathering on cultivating empathy, ethical living and a more compassionate society.',
                'meta' => 'In-person & Webcast available',
                'location' => 'London, UK',
                'venue' => 'Friends House, Euston Road',
                'wide' => true,
            ],
            [
                'id' => 'euro_2',
                'day' => 'WED-FRI',
                'dateRange' => '04-06',
                'month' => 'JUN',
                'year' => '2025',
                'type' => 'Event',
                'status' => 'Open for Registration',
                'statusColor' => 'green',
                'title' => 'Wisdom & Compassion in Daily Life',
                'desc' => null,
                'meta' => null,
                'location' => 'Berlin, Germany',
                'venue' => 'Buddhistisches Haus',
                'wide' => false,
            ],
            [
                'id' => 'euro_3',
                'day' => 'TUE-THU',
                'dateRange' => '10-12',
                'month' => 'JUN',
                'year' => '2025',
                'type' => 'Event',
                'status' => 'Limited Seats',
                'statusColor' => 'amber',
                'title' => 'Emptiness & Interdependence',
                'desc' => null,
                'meta' => 'In-person & Webcast available',
                'location' => 'Paris, France',
                'venue' => 'Centre Culturel Bouddhique',
                'wide' => false,
            ],
            [
                'id' => 'euro_4',
                'day' => 'SAT-SUN',
                'dateRange' => '14-15',
                'month' => 'JUN',
                'year' => '2025',
                'type' => 'Workshop',
                'status' => 'Open for Registration',
                'statusColor' => 'green',
                'title' => 'Mindful Leadership Workshop',
                'desc' => null,
                'meta' => null,
                'location' => 'Zurich, Switzerland',
                'venue' => 'BIA Europe',
                'wide' => false,
            ],
        ];
    }

    /**
     * Kathmandu & Nepal Retreats events. Same field reference as europeanEvents()
     * ('wide' is not used by this section's card layout).
     */
    public static function nepalRetreats(): array
    {
        return [
            [
                'id' => 'nepal_1',
                'day' => 'SUN-TUE',
                'dateRange' => '01-03',
                'month' => 'JUN',
                'year' => '2025',
                'type' => 'Retreat',
                'status' => 'Open for Registration',
                'statusColor' => 'green',
                'title' => 'Repa Retreat Pharping',
                'desc' => '3-Day Silent Retreat on Awareness & Compassion',
                'meta' => null,
                'location' => 'Pharping, Nepal',
                'venue' => 'Repa Retreat Centre',
            ],
            [
                'id' => 'nepal_2',
                'day' => 'DAILY',
                'dateRange' => '07',
                'month' => 'JUN',
                'year' => '2025',
                'type' => 'Session',
                'status' => 'Open for Registration',
                'statusColor' => 'green',
                'title' => 'Morning Yoga Session',
                'desc' => 'Daily guided yoga & breath practice',
                'meta' => null,
                'location' => 'BIA Institute Nepal',
                'venue' => 'Boudha, Kathmandu',
            ],
            [
                'id' => 'nepal_3',
                'day' => 'FRI-SUN',
                'dateRange' => '13-15',
                'month' => 'JUN',
                'year' => '2025',
                'type' => 'Retreat',
                'status' => 'Limited Seats',
                'statusColor' => 'amber',
                'title' => 'Kathmandu Meditation Weekend',
                'desc' => 'Meditation, wisdom & heart practices',
                'meta' => null,
                'location' => 'Kathmandu, Nepal',
                'venue' => 'BIA Institute Nepal',
            ],
            [
                'id' => 'nepal_4',
                'day' => 'SAT',
                'dateRange' => '21',
                'month' => 'JUN',
                'year' => '2025',
                'type' => 'Retreat',
                'status' => 'Open for Registration',
                'statusColor' => 'green',
                'title' => 'Green Tara Practice Day',
                'desc' => 'One-day practice for healing & compassion',
                'meta' => null,
                'location' => 'Kathmandu, Nepal',
                'venue' => 'Swayambhu Area',
            ],
        ];
    }

    /**
     * Filter pills shown under the hero section.
     */
    public static function filters(): array
    {
        return ['All Events', 'Sharing', 'Retreats', 'Webcasts', 'Workshops'];
    }
}