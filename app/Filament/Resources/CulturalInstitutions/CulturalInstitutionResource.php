<?php

namespace App\Filament\Resources\CulturalInstitutions;

use App\Enums\CulturalInstitutionType;
use App\Models\CulturalInstitution;
use BackedEnum;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;

class CulturalInstitutionResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = CulturalInstitution::class;

    protected static BackedEnum|string|null $navigationIcon = Heroicon::User;
    protected static string|\UnitEnum|null $navigationGroup = 'Community';
    protected static ?int $navigationSort = 4;
    protected static ?string $recordTitleAttribute = 'name';

    public static function getPermissionPrefixes(): array
    {
        return [
            'view',
            'view_any',
            'create',
            'update',
            'delete',
            'delete_any',
        ];
    }
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')
                ->required()
                ->reactive()
                ->afterStateUpdated(fn ($state, $get, $set) => $set('slug', \Illuminate\Support\Str::slug($state)))
                ->unique(ignoreRecord: true),
            TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),
            RichEditor::make('description')->columnSpan('full'),
            FileUpload::make('logo_path')
                ->image()
                ->directory('cultural_institutions'),
            TextInput::make('website')->url(),
            TextInput::make('email')->email(),
            TextInput::make('phone'),
            TextInput::make('address'),
            Select::make('type')
                ->options(CulturalInstitutionType::options())
                ->required(),
            DatePicker::make('established_date'),
            Toggle::make('is_active')->label('Active'),
            Toggle::make('is_verified')->label('Verified'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('slug')->toggleable(isToggledHiddenByDefault: true),
                ImageColumn::make('logo_path')
                    ->label('Logo')
                    ->rounded()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('type')
                    ->formatStateUsing(fn ($state) => $state?->label())
                    ->toggleable(isToggledHiddenByDefault: true),
                BadgeColumn::make('is_verified')
                    ->label('Verified')
                    ->color(fn ($state) => $state ? 'success' : 'warning')
                    ->formatStateUsing(fn ($state) => $state ? 'Verified' : 'Not Verified'),
                ToggleColumn::make('is_active')->label('Active')->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
                TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_verified')
                    ->label('Verification Status')
                    ->placeholder('All')
                    ->trueLabel('Verified')
                    ->falseLabel('Not Verified'),
                TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->placeholder('All')
                    ->trueLabel('Active')
                    ->falseLabel('Inactive'),
                SelectFilter::make('type')
                    ->label('Institution Type')
                    ->options(CulturalInstitutionType::options())
                    ->multiple(),
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')->label('Registered From'),
                        DatePicker::make('created_until')->label('Registered Until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['created_from'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['created_until'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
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
            'index' => Pages\ListCulturalInstitutions::route('/'),
            //'create' => Pages\CreateCulturalInstitution::route('/create'),
            'edit' => Pages\EditCulturalInstitution::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = CulturalInstitution::where('is_verified', false)->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }
}
