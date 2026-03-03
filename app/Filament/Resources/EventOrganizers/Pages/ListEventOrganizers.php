<?php

namespace App\Filament\Resources\EventOrganizers\Pages;

use App\Filament\Resources\EventOrganizers\EventOrganizerResource;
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
}
