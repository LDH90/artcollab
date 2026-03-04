<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Artist;
use App\Models\Partner;
use App\Models\ServiceProvider;
use App\Models\EventOrganizer;
use App\Models\Brand;
use App\Models\CulturalInstitution;
use Carbon\Carbon;

class CommunityMetricsStats extends BaseWidget
{
    protected ?string $pollingInterval = '30s';

    public static function canView(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        return $user->can('View:CommunityMetricsStats') ;
    }

    protected function getStats(): array
    {
        $models = [Artist::class, Partner::class, ServiceProvider::class, EventOrganizer::class, Brand::class, CulturalInstitution::class];

        $total = 0;
        $verified = 0;
        $lastMonthTotal = 0;

        foreach ($models as $m) {
            $total += $m::count();
            $verified += $m::where('is_verified', true)->count();
            $lastMonthTotal += $m::where('created_at', '<', Carbon::now()->startOfMonth())->count();
        }

        $pending = $total - $verified;
        $verificationRate = $total > 0 ? round(($verified / $total) * 100, 1) : 0;
        
        $thisMonth = 0;
        $start = Carbon::now()->startOfMonth();
        foreach ($models as $m) {
            $thisMonth += $m::where('created_at', '>=', $start)->count();
        }

        // Calculate growth trend
        $monthGrowth = $lastMonthTotal > 0 ? round((($thisMonth / $lastMonthTotal) * 100) - 100, 1) : 0;
        $growthTrend = $monthGrowth >= 0 ? "↑ {$monthGrowth}%" : "↓ {$monthGrowth}%";
        $trendColor = $monthGrowth >= 0 ? 'success' : 'danger';

        return [
            Stat::make('Total Community Members', $total)
                ->description('All registered members across all resources')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->chart([7, 2, 10, 3, 15, 4, 17]),
            
            Stat::make('Pending Verification', $pending)
                ->description('Awaiting admin review and approval')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Verification Rate', $verificationRate . '%')
                ->description("{$verified} verified of {$total} total")
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([50, 60, 65, 70, 72, 75, $verificationRate]),

            Stat::make('This Month Registered', $thisMonth)
                ->description("Growth: {$growthTrend}")
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color($trendColor),
        ];
    }
}

