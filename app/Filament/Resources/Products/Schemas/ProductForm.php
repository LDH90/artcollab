<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Repeater;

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
                            ->helperText('Upload main product image (recommended: 500x600px)'),
                    ]),

                Section::make('Product Images')
                    ->schema([
                        Repeater::make('images')
                            ->relationship('images')
                            ->schema([
                                FileUpload::make('image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('products')
                                    ->preserveFilenames()
                                    ->required()
                                    ->columnSpanFull(),
                            ])
                            ->minItems(1)
                            ->addActionLabel('Add Image')
                            ->defaultItems(0)
                            ->collapsible()
                            ->collapsed()
                            ->reorderable(true)
                            ->helperText('Add product images that will appear in the detail page'),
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
                            ->placeholder('Add colors (hex codes)')
                            ->helperText('Enter hex color codes separated by commas (e.g., #ef4444,#3b82f6,#000000)')
                            ->markAsRequired(false),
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

