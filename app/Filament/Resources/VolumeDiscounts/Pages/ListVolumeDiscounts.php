<?php

namespace App\Filament\Resources\VolumeDiscounts\Pages;

use App\Filament\Resources\VolumeDiscounts\VolumeDiscountResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVolumeDiscounts extends ListRecords
{
    protected static string $resource = VolumeDiscountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
