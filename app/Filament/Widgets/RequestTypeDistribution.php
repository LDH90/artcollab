<?php

namespace App\Filament\Widgets;

use App\Models\ClientRequest;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class RequestTypeDistribution extends ChartWidget
{
    public ?string $heading = '📊 Request Type Distribution';
    
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $data = ClientRequest::select('request_type', DB::raw('count(*) as count'))
            ->groupBy('request_type')
            ->get();

        $labels = $data->map(fn ($item) => ucfirst(str_replace('-', ' ', $item->request_type)))->toArray();
        $values = $data->pluck('count')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Requests by Type',
                    'data' => $values,
                    'backgroundColor' => [
                        '#0284c7', // Blue
                        '#06b6d4', // Cyan
                        '#0f9488', // Teal
                        '#f59e0b', // Amber
                    ],
                    'borderColor' => [
                        '#1e40af', // Darker Blue
                        '#0891b2', // Darker Cyan
                        '#0d7377', // Darker Teal
                        '#d97706', // Darker Amber
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
