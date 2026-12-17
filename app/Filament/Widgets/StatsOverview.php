<?php

namespace App\Filament\Widgets;

use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Subscriber;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Contact Messages', ContactMessage::count())
                ->description('Total inquiries received')
                ->descriptionIcon('heroicon-o-envelope')
                ->color('primary')
                ->url('?tab=messages'),
            Stat::make('Newsletter Subscribers', Subscriber::count())
                ->description('Active subscriptions')
                ->descriptionIcon('heroicon-o-users')
                ->color('success')
                ->url('?tab=subscribers'),
            Stat::make('Upcoming Events', Event::count())
                ->description('Events scheduled')
                ->descriptionIcon('heroicon-o-calendar')
                ->color('warning')
                ->url('?tab=events'),
            Stat::make('Blog Posts', BlogPost::count())
                ->description('Published articles')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('danger')
                ->url('?tab=posts'),
        ];
    }
}
