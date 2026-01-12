<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Components\Section;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Information')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('slug', \Str::slug($state));
                            }),
                        
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique('products', 'slug', ignoreRecord: true),
                        
                        TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('€')
                            ->step(0.01),
                        
                        Textarea::make('description')
                            ->maxLength(1000)
                            ->rows(4),
                        
                        Toggle::make('active')
                            ->default(true),
                    ]),
            ]);
    }
}
