<?php

namespace App\Filament\Resources\CulturalInstitutions\Pages;

use App\Filament\Resources\CulturalInstitutions\CulturalInstitutionResource;
use App\Filament\Widgets\CulturalInstitutionsStatsWidget;
use App\Filament\Widgets\CulturalInstitutionTypeChart;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCulturalInstitutions extends ListRecords
{
    protected static string $resource = CulturalInstitutionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            CulturalInstitutionsStatsWidget::class,
            CulturalInstitutionTypeChart::class,
        ];
    }
}
