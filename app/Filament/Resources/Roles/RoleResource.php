<?php

namespace App\Filament\Resources\Roles;

use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\MultiSelect;
use Filament\Tables\Filters;
use Filament\Support\Icons\Heroicon;
use Spatie\Permission\Models\Role as RoleModel;

class RoleResource extends Resource
{
    protected static ?string $model = RoleModel::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::ShieldCheck;
    protected static string|\UnitEnum|null $navigationGroup = 'Parametre';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('guard_name')
                    ->required()
                    ->default('web'),
                MultiSelect::make('permissions')
                    ->relationship('permissions', 'name')
                    ->preload()
                    ->label('Permissions'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('guard_name')->sortable(),
                TextColumn::make('permissions.name')
                    ->label('Permissions')
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->dateTime()->sortable(),
                TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // add filters if needed
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // add relation managers here
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRoles::route('/'),
            //'create' => Pages\CreateRole::route('/create'),
            //'edit' => Pages\EditRole::route('/{record}/edit'),
        ];
    }
}
