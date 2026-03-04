<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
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

    public static function canView(): bool

    {
        $user = auth()->user();
        // Allow stats overview if user can view any major resource
        return $user->can('View:Article') || 
               $user->can('View:Event') || 
               $user->can('View:Artist') || 
               $user->can('View:Brand') || 
               $user->can('View:Partner') || 
               $user->can('View:CulturalInstitution') || 
               $user->can('View:ServiceProvider') || 
               $user->can('View:EventOrganizer');
    }

    protected function getStats(): array
    {
        return [
            // user verification KPIs
            Stat::make('Admin panel users', User::count())
                ->description('All registered users')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            // existing stats
            Stat::make('Articles', Article::count())
                ->description('Total published articles')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),

            Stat::make('Events', \App\Models\Event::count())
                ->description('Scheduled events')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning'),

            // newly added entity counts
            Stat::make('Artists', \App\Models\Artist::count())
                ->description('Registered artists in the community')
                ->descriptionIcon('heroicon-m-user-circle')
                ->color('success'),

            Stat::make('Brands', \App\Models\Brand::count())
                ->description('Active brands in the ecosystem')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('warning'),

            Stat::make('Partners', \App\Models\Partner::count())
                ->description('Active partnerships')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),

            Stat::make('Institutions', \App\Models\CulturalInstitution::count())
                ->description('Cultural institutions')
                ->descriptionIcon('heroicon-m-building-library')
                ->color('info'),

            Stat::make('Organizers', \App\Models\EventOrganizer::count())
                ->description('Event organizers')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('danger'),

            Stat::make('Service Providers', \App\Models\ServiceProvider::count())
                ->description('Available service providers')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('success'),
        ];
    }
}
