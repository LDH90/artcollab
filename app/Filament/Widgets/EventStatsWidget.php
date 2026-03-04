<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class EventStatsWidget extends BaseWidget
{
    public static function canView(): bool

    {
        return auth()->user()->can('View:Event');
    }

    protected function getStats(): array
    {
        $total = Event::count();
        $published = Event::where('is_published', true)->count();
        $upcoming = Event::where('start_date', '>=', Carbon::now())->count();
        $past = Event::where('end_date', '<', Carbon::now())->count();
        $publishRate = $total > 0 ? round(($published / $total) * 100, 1) : 0;

        return [
            Stat::make('Total Events', $total)
                ->description('All events managed')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('primary'),

            Stat::make('Published', $published)
                ->description("{$publishRate}% published")
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Upcoming', $upcoming)
                ->description('Events yet to occur')
                ->descriptionIcon('heroicon-m-arrow-right-circle')
                ->color('info'),

            Stat::make('Past', $past)
                ->description('Already finished')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
