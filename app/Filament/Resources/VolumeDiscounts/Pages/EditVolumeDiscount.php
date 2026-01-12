<?php

namespace App\Filament\Resources\VolumeDiscounts\Pages;

use App\Filament\Resources\VolumeDiscounts\VolumeDiscountResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVolumeDiscount extends EditRecord
{
    protected static string $resource = VolumeDiscountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
