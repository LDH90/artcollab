<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use Filament\Resources\Pages\EditRecord;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    protected function afterSave(): void
    {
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
