<?php

namespace App\Filament\Widgets;

use App\Models\Brand;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class BrandsStatsWidget extends BaseWidget
{
    public static function canView(): bool
    {
        return auth()->user()->can('View:Brand');
    }

    protected function getStats(): array
    {
        $total = Brand::count();
        $verified = Brand::where('is_verified', true)->count();
        $pending = Brand::where('is_verified', false)->count();
        $thisMonth = Brand::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        $verificationRate = $total > 0 ? round(($verified / $total) * 100, 1) : 0;

        return [
            Stat::make('Total Brands', $total)
                ->description('Registered brands')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('primary'),
            
            Stat::make('New This Month', $thisMonth)
                ->description('Recent additions')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            
            Stat::make('Verified', $verified)
                ->description("{$verificationRate}% verified")
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
            
            Stat::make('Pending', $pending)
                ->description('Awaiting review')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('warning'),
        ];
    }
}
