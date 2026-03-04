<?php

namespace App\Filament\Widgets;

use App\Models\ServiceProvider;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class ServiceProvidersStatsWidget extends BaseWidget
{
    public static function canView(): bool

    {
        return auth()->user()->can('View:ServiceProvider');
    }

    protected function getStats(): array
    {
        $total = ServiceProvider::count();
        $verified = ServiceProvider::where('is_verified', true)->count();
        $pending = ServiceProvider::where('is_verified', false)->count();
        $thisMonth = ServiceProvider::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        $verificationRate = $total > 0 ? round(($verified / $total) * 100, 1) : 0;

        return [
            Stat::make('Total Providers', $total)
                ->description('Service providers available')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('primary'),
            
            Stat::make('New This Month', $thisMonth)
                ->description('New service providers')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            
            Stat::make('Verified', $verified)
                ->description("{$verificationRate}% verified")
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
            
            Stat::make('Pending', $pending)
                ->description('Awaiting approval')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('warning'),
        ];
    }
}
