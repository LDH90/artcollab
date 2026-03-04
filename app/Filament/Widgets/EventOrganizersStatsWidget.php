<?php

namespace App\Filament\Widgets;

use App\Models\EventOrganizer;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class EventOrganizersStatsWidget extends BaseWidget
{
   public static function canView(): bool

    {
        return auth()->user()->can('View:EventOrganizer');
    }

    protected function getStats(): array
    {
        $total = EventOrganizer::count();
        $verified = EventOrganizer::where('is_verified', true)->count();
        $pending = EventOrganizer::where('is_verified', false)->count();
        $thisMonth = EventOrganizer::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        $verificationRate = $total > 0 ? round(($verified / $total) * 100, 1) : 0;

        return [
            Stat::make('Total Organizers', $total)
                ->description('Event organizers registered')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),
            
            Stat::make('New This Month', $thisMonth)
                ->description('Recent registrations')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            
            Stat::make('Verified', $verified)
                ->description("{$verificationRate}% verified")
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
            
            Stat::make('Pending', $pending)
                ->description('Under review')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('warning'),
        ];
    }
}
