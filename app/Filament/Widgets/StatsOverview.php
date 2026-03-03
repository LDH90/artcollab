<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    /**
     * The interval at which the widget should poll for updates.
     * Set to null to disable polling, or use a value such as '10s'.
     *
     * @var ?string
     */
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        return [
            Stat::make('Articles', Article::count())
                ->description('Total published articles')
                ->color('primary'),

            Stat::make('Users', User::count())
                ->description('Registered users')
                ->color('success'),

            Stat::make('Events', \App\Models\Event::count())
                ->description('Scheduled events')
                ->color('info'),

            // newly added entity counts
            Stat::make('Artists', \App\Models\Artist::count())
                ->description('Registered artists')
                ->color('secondary'),

            Stat::make('Brands', \App\Models\Brand::count())
                ->description('Defined brands')
                ->color('warning'),

            Stat::make('Partners', \App\Models\Partner::count())
                ->description('Active partners')
                ->color('success'),

            Stat::make('Institutions', \App\Models\CulturalInstitution::count())
                ->description('Cultural institutions')
                ->color('tertiary'),

            Stat::make('Organizers', \App\Models\EventOrganizer::count())
                ->description('Event organizers')
                ->color('info'),

            Stat::make('Service Providers', \App\Models\ServiceProvider::count())
                ->description('Available service providers')
                ->color('danger'),
        ];
    }
}
