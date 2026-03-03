<?php

namespace App\Filament\Resources\ProfileValidations\Pages;

use App\Filament\Resources\ProfileValidations\ProfileValidationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProfileValidations extends ListRecords
{
    protected static string $resource = ProfileValidationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
