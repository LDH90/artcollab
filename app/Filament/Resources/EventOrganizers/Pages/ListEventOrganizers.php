<?php

namespace App\Filament\Resources\EventOrganizers\Pages;

use App\Filament\Resources\EventOrganizers\EventOrganizerResource;
use App\Filament\Widgets\EventOrganizersStatsWidget;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEventOrganizers extends ListRecords
{
    protected static string $resource = EventOrganizerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            EventOrganizersStatsWidget::class,
        ];
    }
}
