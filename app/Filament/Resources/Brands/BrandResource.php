<?php

namespace App\Filament\Resources\Brands;

use App\Models\Brand;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;

use Filament\Tables\Columns\ImageColumn;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\BadgeColumn;

class BrandResource extends Resource
{
    protected static ?string $model = Brand::class;

    protected static BackedEnum|string|null $navigationIcon = Heroicon::Briefcase;
    protected static string|\UnitEnum|null $navigationGroup = 'Community';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'name';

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
                ->directory('brands'),
            TextInput::make('website')->url(),
            TextInput::make('email')->email(),
            TextInput::make('phone'),
            TextInput::make('address'),
            TextInput::make('established_year'),
            TextInput::make('social_links')
                ->placeholder('json encoded or comma-separated'),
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
                TextColumn::make('website')->toggleable(isToggledHiddenByDefault: true),
                BadgeColumn::make('is_verified')
                    ->label('Verified')
                    ->color(fn ($state) => $state ? 'success' : 'warning')
                    ->formatStateUsing(fn ($state) => $state ? 'Verified' : 'Not Verified'),
                ToggleColumn::make('is_active')->label('Active')->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
                TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListBrands::route('/'),
            //'create' => Pages\CreateBrand::route('/create'),
            'edit' => Pages\EditBrand::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Brand::where('is_verified', false)->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }
}
