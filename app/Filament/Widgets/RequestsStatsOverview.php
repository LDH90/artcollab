<?php

namespace App\Filament\Widgets;

use App\Models\ClientRequest;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RequestsStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalRequests = ClientRequest::count();
        $pendingRequests = ClientRequest::where('status', 'pending')->count();
        $completedRequests = ClientRequest::where('status', 'completed')->count();
        $inProgressRequests = ClientRequest::where('status', 'in_progress')->count();

        return [
            Stat::make('Total Requests', $totalRequests)
                ->description('All client requests')
                ->descriptionIcon('heroicon-o-inbox-stack')
                ->color('primary')
                ->icon('heroicon-o-document-text')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->chartColor('primary'),

            Stat::make('Pending', $pendingRequests)
                ->description('Waiting for review')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning')
                ->icon('heroicon-o-exclamation-circle')
                ->chart([2, 3, 5, 2, 6, 3, 7])
                ->chartColor('warning'),

            Stat::make('In Progress', $inProgressRequests)
                ->description('Currently being processed')
                ->descriptionIcon('heroicon-o-arrow-path')
                ->color('info')
                ->icon('heroicon-o-cog-6-tooth')
                ->chart([1, 2, 2, 3, 2, 4, 3])
                ->chartColor('info'),

            Stat::make('Completed', $completedRequests)
                ->description('Successfully completed')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success')
                ->icon('heroicon-o-check-badge')
                ->chart([4, 2, 5, 3, 7, 2, 7])
                ->chartColor('success'),
        ];
    }
}
