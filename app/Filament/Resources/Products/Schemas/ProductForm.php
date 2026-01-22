<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Components\Section;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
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
                            ->rows(3)
                            ->label('Description (Legacy)'),
                    ]),

                Section::make('Product Details')
                    ->schema([
                        Textarea::make('short_description')
                            ->maxLength(500)
                            ->rows(3)
                            ->label('Short Description')
                            ->helperText('Used in product listings'),

                        Textarea::make('full_description')
                            ->maxLength(10000)
                            ->rows(5)
                            ->label('Full Description')
                            ->helperText('Used on product detail page'),
                        
                        FileUpload::make('image')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->preserveFilenames()
                            ->nullable()
                            ->helperText('Upload product image (recommended: 500x600px)'),
                    ]),

                Section::make('Customization Options')
                    ->schema([
                        Toggle::make('customizable')
                            ->default(false)
                            ->live()
                            ->label('Product is Customizable'),

                        TagsInput::make('sizes')
                            ->separator(',')
                            ->placeholder('Add sizes (XS, S, M, L, XL, 2XL, etc.)')
                            ->helperText('Enter sizes separated by commas'),

                        TagsInput::make('colors')
                            ->separator(',')
                            ->placeholder('Add colors (Black, White, Red, etc.)')
                            ->helperText('Enter colors separated by commas'),
                    ]),

                Section::make('Status')
                    ->schema([
                        Toggle::make('active')
                            ->default(true)
                            ->label('Active (Show in store)'),
                    ]),
            ]);
    }
}

