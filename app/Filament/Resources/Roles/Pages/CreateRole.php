<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    protected function afterCreate(): void
    {
        parent::afterCreate();
        $this->syncPermissions();
    }

    protected function syncPermissions(): void
    {
        $data = $this->form->getState();
        $permissions = collect($data)
            ->filter(fn($value) => is_array($value))
            ->flatten()
            ->unique()
            ->toArray();

        $this->record->syncPermissions($permissions);
    }
}
