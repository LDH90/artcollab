<?php

namespace App\Filament\Resources\CulturalInstitutions\Pages;

use App\Filament\Resources\CulturalInstitutions\CulturalInstitutionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Auth;
use App\Mail\ProfileApproved;
use App\Mail\ProfileRejected;
use Illuminate\Support\Facades\Mail;
use Filament\Forms\Components\Textarea;

class EditCulturalInstitution extends EditRecord
{
    protected static string $resource = CulturalInstitutionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->label(fn () => $this->record->is_verified ? 'Approved' : 'Approve')
                ->color('success')
                ->icon('heroicon-m-check-circle')
                ->disabled(fn () => $this->record->is_verified)
                ->requiresConfirmation(fn () => !$this->record->is_verified)
                ->modalHeading('Approve Profile')
                ->modalDescription('Are you sure you want to approve this cultural institution profile?')
                ->modalSubmitActionLabel('Yes, Approve')
                ->action(function () {
                    $this->record->update(['is_verified' => true]);
                    
                    if ($this->record->email) {
                        Mail::to($this->record->email)->send(
                            new ProfileApproved(
                                $this->record->name,
                                'cultural_institution',
                                $this->record->email
                            )
                        );
                    }
                    
                    $this->redirect($this->getResource()::getUrl('index'));
                }),

            Action::make('reject')
                ->label(fn () => $this->record->is_verified ? 'Rejected' : 'Reject')
                ->color('danger')
                ->icon('heroicon-m-x-circle')
                ->disabled(fn () => $this->record->is_verified)
                ->form([
                    Textarea::make('rejection_reason')
                        ->label('Rejection Reason')
                        ->placeholder('Provide feedback for the applicant...')
                        ->rows(4)
                        ->required(),
                ])
                ->action(function (array $data) {
                    $this->record->update(['is_verified' => false]);
                    
                    if ($this->record->email) {
                        Mail::to($this->record->email)->send(
                            new ProfileRejected(
                                $this->record->name,
                                'cultural_institution',
                                $this->record->email,
                                $data['rejection_reason'] ?? null
                            )
                        );
                    }
                    
                    $this->redirect($this->getResource()::getUrl('index'));
                }),

            DeleteAction::make(),
        ];
    }
}
