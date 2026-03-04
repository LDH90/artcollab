<?php

namespace App\Filament\Widgets;

use App\Models\CulturalInstitution;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class CulturalInstitutionsStatsWidget extends BaseWidget
{
    public static function canView(): bool

    {
        return auth()->user()->can('View:CulturalInstitution');
    }

    protected function getStats(): array
    {
        $total = CulturalInstitution::count();
        $verified = CulturalInstitution::where('is_verified', true)->count();
        $pending = CulturalInstitution::where('is_verified', false)->count();
        $thisMonth = CulturalInstitution::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        $verificationRate = $total > 0 ? round(($verified / $total) * 100, 1) : 0;

        return [
            Stat::make('Total Institutions', $total)
                ->description('Cultural institutions registered')
                ->descriptionIcon('heroicon-m-building-library')
                ->color('primary'),
            
            Stat::make('New This Month', $thisMonth)
                ->description('New registrations')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            
            Stat::make('Verified', $verified)
                ->description("{$verificationRate}% verified")
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
            
            Stat::make('Pending', $pending)
                ->description('Awaiting verification')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('warning'),
        ];
    }
}
