<?php

namespace App\Filament\Widgets;

use App\Models\Artist;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class ArtistsStatsWidget extends BaseWidget
{
    public static function canView(): bool
    {
        return auth()->user()->can('View:Artist');
    }

    protected function getStats(): array
    {
        $total = Artist::count();
        $verified = Artist::where('is_verified', true)->count();
        $pending = Artist::where('is_verified', false)->count();
        $thisMonth = Artist::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        $verificationRate = $total > 0 ? round(($verified / $total) * 100, 1) : 0;

        return [
            Stat::make('Total Artists', $total)
                ->description('Registered artists in the community')
                ->descriptionIcon('heroicon-m-user-circle')
                ->color('primary'),
            
            Stat::make('New This Month', $thisMonth)
                ->description('Recent registrations')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            
            Stat::make('Verified', $verified)
                ->description("{$verificationRate}% verification rate")
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
            
            Stat::make('Pending', $pending)
                ->description('Awaiting review')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('warning'),
        ];
    }
}
