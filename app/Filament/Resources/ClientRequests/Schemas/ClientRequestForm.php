<?php

namespace App\Filament\Resources\ClientRequests\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Schema;

class ClientRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Client Information')
                    ->description('Enter the client details')
                    ->columns(2)
                    ->collapsible()
                    ->components([
                        TextInput::make('name')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('John Doe')
                            ,
                        TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->placeholder('john@example.com')
                            ,
                        TextInput::make('phone')
                            ->label('Phone Number')
                            ->tel()
                            ->required()
                            ->maxLength(20)
                            ->placeholder('+1 (555) 123-4567')
                            ,
                        Select::make('request_type')
                            ->label('Request Type')
                            ->options([
                                'custom-design' => 'Custom Design',
                                'consultation' => 'Consultation',
                                'bulk-order' => 'Bulk Order',
                                'quote_request' => 'Quote Request',
                                'pricing_order' => 'Pricing Order',
                                'other' => 'Other',
                            ])
                            ->placeholder('Select a request type')
                            ->nullable()
                    ]),

                Section::make('Request Details')
                    ->description('Provide information about the request')
                    ->collapsed(false)
                    ->components([
                        Textarea::make('message')
                            ->label('Message')
                            ->required()
                            ->maxLength(1000)
                            ->rows(6)
                            ->placeholder('Tell us about your project, ideas, and requirements...')
                            ->hint('Maximum 1000 characters'),
                    ]),

                Section::make('Order Details')
                    ->description('Product and pricing information from pricing calculator')
                    ->collapsed(true)
                    ->columns(2)
                    ->components([
                        ViewField::make('order_details')
                            ->view('filament.components.order-details-view')
                            ->columnSpanFull(),
                    ]),

                Section::make('Status Management')
                    ->description('Update the request status')
                    ->collapsed(false)
                    ->components([
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'in_progress' => 'In Progress',
                                'completed' => 'Completed',
                            ])
                            ->default('pending')
                            ->required(),
                    ]),
            ]);
    }
}
