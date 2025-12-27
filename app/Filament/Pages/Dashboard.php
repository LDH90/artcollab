<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\RequestsStatsOverview;
use App\Filament\Widgets\RequestTypeDistribution;
use App\Filament\Widgets\RequestsTrendChart;
use App\Filament\Widgets\RecentRequests;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            RequestsStatsOverview::class,
            RequestTypeDistribution::class,
            RequestsTrendChart::class,
            RecentRequests::class,
        ];
    }
}
