<?php

namespace App\Filament\Widgets;

use App\Models\Partner;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class PartnersStatsWidget extends BaseWidget
{
    public static function canView(): bool

    {
        return auth()->user()->can('View:Partner');
    }

    protected function getStats(): array
    {
        $total = Partner::count();
        $verified = Partner::where('is_verified', true)->count();
        $pending = Partner::where('is_verified', false)->count();
        $thisMonth = Partner::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        $verificationRate = $total > 0 ? round(($verified / $total) * 100, 1) : 0;

        return [
            Stat::make('Total Partners', $total)
                ->description('Active partnerships')
                // ->descriptionIcon('heroicon-m-handshake')    
                ->color('primary'),
            
            Stat::make('New This Month', $thisMonth)
                ->description('Recent partnerships')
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
