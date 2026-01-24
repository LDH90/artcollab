<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Overview')
                    ->schema([
                        TextEntry::make('name')
                            ->size('lg')
                            ->weight('bold'),
                        
                        TextEntry::make('slug')
                            ->copyable()
                            ->copyableState(fn ($state) => route('products.show', $state)),

                        TextEntry::make('price')
                            ->money('eur')
                            ->size('lg')
                            ->weight('bold')
                            ->color('success'),

                        TextEntry::make('active')
                            ->label('Status')
                            ->formatStateUsing(fn ($state) => $state ? 'Active' : 'Inactive')
                            ->badge()
                            ->color(fn ($state) => $state ? 'success' : 'danger'),

                        IconEntry::make('customizable')
                            ->boolean()
                            ->label('Customizable Product'),
                    ])
                    ->columns(2),

                Section::make('Descriptions')
                    ->schema([
                        TextEntry::make('description')
                            ->label('Description (Legacy)')
                            ->prose()
                            ->columnSpanFull(),

                        TextEntry::make('short_description')
                            ->label('Short Description')
                            ->prose()
                            ->columnSpanFull(),

                        TextEntry::make('full_description')
                            ->label('Full Description')
                            ->prose()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Visual & Customization')
                    ->schema([
                        ImageEntry::make('image')
                            ->label('Product Image')
                            ->columnSpanFull(),

                        TextEntry::make('sizes')
                            ->label('Available Sizes')
                            ->formatStateUsing(function ($state) {
                                if (!$state) return 'None';
                                $array = is_array($state) ? $state : array_filter(array_map('trim', explode(',', $state)));
                                return implode(', ', $array);
                            })
                            ->columnSpanFull(),

                        TextEntry::make('colors')
                            ->label('Available Colors')
                            ->formatStateUsing(function ($state) {
                                if (!$state) return 'None';
                                $array = is_array($state) ? $state : array_filter(array_map('trim', explode(',', $state)));
                                return implode(', ', $array);
                            })
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}

