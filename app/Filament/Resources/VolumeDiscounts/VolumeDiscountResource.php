<?php

namespace App\Filament\Resources\VolumeDiscounts;

use App\Filament\Resources\VolumeDiscounts\Pages\CreateVolumeDiscount;
use App\Filament\Resources\VolumeDiscounts\Pages\EditVolumeDiscount;
use App\Filament\Resources\VolumeDiscounts\Pages\ListVolumeDiscounts;
use App\Filament\Resources\VolumeDiscounts\Schemas\VolumeDiscountForm;
use App\Filament\Resources\VolumeDiscounts\Tables\VolumeDiscountsTable;
use App\Models\VolumeDiscount;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VolumeDiscountResource extends Resource
{
    protected static ?string $model = VolumeDiscount::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return VolumeDiscountForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VolumeDiscountsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVolumeDiscounts::route('/'),
            // 'create' => CreateVolumeDiscount::route('/create'),
            // 'edit' => EditVolumeDiscount::route('/{record}/edit'),
        ];
    }
}
