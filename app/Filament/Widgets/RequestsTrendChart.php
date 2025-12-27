<?php

namespace App\Filament\Widgets;

use App\Models\ClientRequest;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RequestsTrendChart extends ChartWidget
{
    public ?string $heading = '📈 Requests Trend (Last 7 Days)';
    
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = ClientRequest::select(
                DB::raw('DATE(created_at) as date'),
                'status',
                DB::raw('count(*) as count')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get();

        // Get all dates in last 7 days
        $dates = [];
        for ($i = 6; $i >= 0; $i--) {
            $dates[] = Carbon::now()->subDays($i)->format('Y-m-d');
        }

        // Organize data by status
        $pending = [];
        $inProgress = [];
        $completed = [];

        foreach ($dates as $date) {
            $pendingCount = $data->where('date', $date)->where('status', 'pending')->sum('count');
            $inProgressCount = $data->where('date', $date)->where('status', 'in_progress')->sum('count');
            $completedCount = $data->where('date', $date)->where('status', 'completed')->sum('count');

            $pending[] = $pendingCount;
            $inProgress[] = $inProgressCount;
            $completed[] = $completedCount;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pending',
                    'data' => $pending,
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                    'fill' => true,
                    'borderWidth' => 2,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'In Progress',
                    'data' => $inProgress,
                    'borderColor' => '#06b6d4',
                    'backgroundColor' => 'rgba(6, 182, 212, 0.1)',
                    'fill' => true,
                    'borderWidth' => 2,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Completed',
                    'data' => $completed,
                    'borderColor' => '#0f9488',
                    'backgroundColor' => 'rgba(15, 148, 136, 0.1)',
                    'fill' => true,
                    'borderWidth' => 2,
                    'tension' => 0.4,
                ],
            ],
            'labels' => array_map(fn ($date) => Carbon::parse($date)->format('M d'), $dates),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
