<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Artist;
use App\Models\Partner;
use App\Models\ServiceProvider;
use App\Models\EventOrganizer;
use App\Models\Brand;
use App\Models\CulturalInstitution;
use Carbon\Carbon;

class CommunityMonthlyGrowthChart extends ChartWidget
{
    protected ?string $heading = '📈 Community Growth Trends';
    protected ?string $description = 'Monthly registration trends across all community resources (last 12 months)';
    protected ?string $pollingInterval = '30s';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user->can('View:CommunityMetricsStats') ;

    }

    protected function getData(): array
    {
        $months = 12;
        $labels = [];
        $period = [];
        
        for ($i = $months - 1; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i)->startOfMonth();
            $labels[] = $m->format('M Y');
            $period[] = $m;
        }

        $resources = [
            'Artists' => Artist::class,
            'Partners' => Partner::class,
            'Service Providers' => ServiceProvider::class,
            'Event Organizers' => EventOrganizer::class,
            'Brands' => Brand::class,
            'Institutions' => CulturalInstitution::class,
        ];

        $datasets = [];
        $colors = [
            ['border' => '#3B82F6', 'bg' => '#3B82F6'],      // Blue
            ['border' => '#10B981', 'bg' => '#10B981'],      // Green
            ['border' => '#F59E0B', 'bg' => '#F59E0B'],      // Amber
            ['border' => '#EF4444', 'bg' => '#EF4444'],      // Red
            ['border' => '#8B5CF6', 'bg' => '#8B5CF6'],      // Purple
            ['border' => '#06B6D4', 'bg' => '#06B6D4'],      // Cyan
        ];
        $idx = 0;

        foreach ($resources as $key => $model) {
            $counts = [];
            foreach ($period as $m) {
                $start = $m->copy()->startOfMonth();
                $end = $m->copy()->endOfMonth();
                $counts[] = $model::whereBetween('created_at', [$start, $end])->count();
            }
            
            $color = $colors[$idx % count($colors)];
            $datasets[] = [
                'label' => $key,
                'data' => $counts,
                'borderColor' => $color['border'],
                'backgroundColor' => $color['bg'] . '15',
                'borderWidth' => 2.5,
                'fill' => true,
                'tension' => 0.35,
                'pointRadius' => 4,
                'pointHoverRadius' => 6,
                'pointBackgroundColor' => $color['border'],
                'pointBorderColor' => '#fff',
                'pointBorderWidth' => 2,
            ];
            $idx++;
        }

        return [
            'datasets' => $datasets,
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'display' => true,
                        'color' => 'rgba(0, 0, 0, 0.05)',
                        'drawBorder' => false,
                    ],
                    'ticks' => [
                        'font' => ['size' => 12],
                        'padding' => 8,
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                    'ticks' => [
                        'font' => ['size' => 11],
                        'maxRotation' => 45,
                        'minRotation' => 0,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                    'labels' => [
                        'padding' => 15,
                        'font' => ['size' => 12, 'weight' => '500'],
                        'usePointStyle' => true,
                        'pointStyle' => 'circle',
                    ],
                ],
                'filler' => [
                    'propagate' => true,
                ],
            ],
            'interaction' => [
                'mode' => 'index',
                'intersect' => false,
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}

