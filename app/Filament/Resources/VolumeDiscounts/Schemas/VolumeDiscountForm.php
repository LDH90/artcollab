<?php

namespace App\Filament\Resources\VolumeDiscounts\Schemas;

use Filament\Schemas\Components\Section;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VolumeDiscountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Discount Settings')
                    ->schema([
                        TextInput::make('min_quantity')
                            ->label('Minimum Quantity')
                            ->required()
                            ->numeric()
                            ->minValue(1),
                        
                        TextInput::make('max_quantity')
                            ->label('Maximum Quantity (Leave empty for unlimited)')
                            ->numeric()
                            ->minValue(1),
                        
                        TextInput::make('discount_percent')
                            ->label('Discount Percentage')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix('%'),
                        
                        TextInput::make('label')
                            ->label('Display Label (e.g., "8-19 Items")')
                            ->maxLength(255)
                            ->placeholder('e.g., 8-19 Items'),
                        
                        Toggle::make('active')
                            ->default(true),
                    ]),
            ]);
    }
}
