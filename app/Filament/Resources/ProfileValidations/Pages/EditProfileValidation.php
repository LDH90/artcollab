<?php

namespace App\Filament\Resources\ProfileValidations\Pages;

use App\Filament\Resources\ProfileValidations\ProfileValidationResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditProfileValidation extends EditRecord
{
    protected static string $resource = ProfileValidationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->color('success')
                ->icon('heroicon-m-check-circle')
                ->form([])
                ->action(function () {
                    $this->record->approve(Auth::id());
                    $this->redirect($this->getResource()::getUrl('index'));
                })
                ->visible(fn () => $this->record->status !== 'approved'),

            Action::make('reject')
                ->color('danger')
                ->icon('heroicon-m-x-circle')
                ->form([])
                ->action(function () {
                    $this->record->reject(Auth::id());
                    $this->redirect($this->getResource()::getUrl('index'));
                })
                ->visible(fn () => $this->record->status !== 'rejected'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
