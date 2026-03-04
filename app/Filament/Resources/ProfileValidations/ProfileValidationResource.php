<?php

namespace App\Filament\Resources\ProfileValidations;

use App\Models\ProfileValidationRequest;
use BackedEnum;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;

class ProfileValidationResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = ProfileValidationRequest::class;

    protected static BackedEnum|string|null $navigationIcon = Heroicon::CheckCircle;
    protected static string|\UnitEnum|null $navigationGroup = 'Admin';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'id';
    protected static ?string $label = 'Profile Validation';
    protected static ?string $pluralLabel = 'Profile Validations';

    public static function getPermissionPrefixes(): array
    {
        return [
            'view',
            'view_any',
            'update',
            'delete',
            'delete_any',
        ];
    }
    
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('entity_type')
                ->label('Type')
                ->disabled(),
            TextInput::make('entity_id')
                ->label('Entity ID')
                ->disabled(),
            TextInput::make('requester_name')
                ->disabled(),
            TextInput::make('requester_email')
                ->email()
                ->disabled(),
            TextInput::make('requester_phone')
                ->disabled(),

            RichEditor::make('submission_notes')
                ->label('Submission Notes')
                ->disabled()
                ->columnSpan('full'),

            // display the raw profile payload so admin can review what was submitted
            Textarea::make('profile_data')
                ->label('Submitted Profile Data')
                ->disabled()
                ->columnSpan('full')
                ->json(),

            Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'under_review' => 'Under Review',
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                ])
                ->required(),

            RichEditor::make('admin_notes')
                ->label('Admin Notes/Feedback')
                ->columnSpan('full'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                BadgeColumn::make('entity_type')
                    ->label('Type')
                    ->sortable()
                    ->colors([
                        'primary' => 'artist',
                        'success' => 'brand',
                        'info' => 'partner',
                        'warning' => 'cultural_institution',
                        'danger' => 'event_organizer',
                        'secondary' => 'service_provider',
                    ]),
                TextColumn::make('requester_name')->searchable()->sortable(),
                TextColumn::make('requester_email')->searchable(),
                BadgeColumn::make('status')
                    ->label('Status')
                    ->sortable()
                    ->colors([
                        'warning' => 'pending',
                        'info' => 'under_review',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ]),
                TextColumn::make('profile_data')
                    ->label('Payload')
                    ->limit(40)
                    ->tooltip(fn ($record) => json_encode($record->profile_data)),
                TextColumn::make('reviewed_by')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->dateTime()->sortable(),
                TextColumn::make('reviewed_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProfileValidations::route('/'),
            'edit' => Pages\EditProfileValidation::route('/{record}/edit'),
        ];
    }
}
