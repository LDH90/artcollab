<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\CulturalInstitution;
use App\Enums\CulturalInstitutionType;

class CulturalInstitutionTypeChart extends ChartWidget
{
    protected ?string $heading = 'Institution Types Distribution';
    protected ?string $description = 'Breakdown of registered cultural institutions by type';
    protected ?string $pollingInterval = '60s';

    public static function canView(): bool
    {
        return auth()->user()->can('View:CulturalInstitution');
    }

    protected function getData(): array
    {
        // count per type
        $counts = CulturalInstitution::query()
            ->select('type', \DB::raw('count(*) as total'))
            ->groupBy('type')
            ->pluck('total', 'type')
            ->toArray();

        $labels = [];
        $data = [];

        foreach ($counts as $typeValue => $total) {
            $label = CulturalInstitutionType::from($typeValue)->label();
            // show number inside label so legend/circle indicates counts
            $labels[] = sprintf('%s (%d)', $label, $total);
            $data[] = $total;
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $data,
                    // let Chart.js choose colors; optional custom palette below
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'right',
                    'labels' => [
                        'font' => ['size' => 12],
                        'boxWidth' => 12,
                        'padding' => 10,
                    ],
                ],
                'tooltip' => [
                    'callbacks' => [
                        'label' => "function(context) { return context.label + ': ' + context.formattedValue; }",
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
