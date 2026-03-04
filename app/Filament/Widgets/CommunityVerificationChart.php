<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use App\Models\Artist;
use App\Models\Partner;
use App\Models\ServiceProvider;
use App\Models\EventOrganizer;
use App\Models\Brand;
use App\Models\CulturalInstitution;

class CommunityVerificationChart extends ChartWidget
{
    protected ?string $heading = '✓ Community Verification Status';
    protected ?string $pollingInterval = '30s';
    protected ?string $description = 'Verified vs Pending members by resource type';

    public static function canView(): bool
    {
        $user = auth()->user();
        return $user->can('View:Artist') || 
               $user->can('View:Partner') || 
               $user->can('View:ServiceProvider') || 
               $user->can('View:EventOrganizer') || 
               $user->can('View:Brand') || 
               $user->can('View:CulturalInstitution');
    }

    protected function getData(): array
    {
        $resources = [
            'Artists' => Artist::class,
            'Partners' => Partner::class,
            'Service Providers' => ServiceProvider::class,
            'Event Organizers' => EventOrganizer::class,
            'Brands' => Brand::class,
            'Institutions' => CulturalInstitution::class,
        ];

        $verified = [];
        $pending = [];

        foreach ($resources as $label => $model) {
            $verified[] = $model::where('is_verified', true)->count();
            $pending[] = $model::where('is_verified', false)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Verified ✓',
                    'data' => $verified,
                    'backgroundColor' => '#10B981',
                    'borderColor' => '#059669',
                    'borderWidth' => 1,
                    'borderRadius' => 4,
                ],
                [
                    'label' => 'Pending ⏳',
                    'data' => $pending,
                    'backgroundColor' => '#F59E0B',
                    'borderColor' => '#D97706',
                    'borderWidth' => 1,
                    'borderRadius' => 4,
                ],
            ],
            'labels' => array_keys($resources),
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
                    ],
                    'ticks' => [
                        'font' => ['size' => 12],
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                    'ticks' => [
                        'font' => ['size' => 11],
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
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

