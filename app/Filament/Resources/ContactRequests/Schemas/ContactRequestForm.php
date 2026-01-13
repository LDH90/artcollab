<?php

namespace App\Filament\Resources\ContactRequests\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Client Information')
                    ->description('Client contact details')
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
                                'other' => 'Other',
                            ])
                            ->placeholder('Select a request type')
                            ->required()
                    ]),

                Section::make('Request Details')
                    ->description('Message and details from the client')
                    ->collapsed(false)
                    ->components([
                        Textarea::make('message')
                            ->label('Message')
                            ->required()
                            ->maxLength(1000)
                            ->rows(6)
                            ->placeholder('Tell us about your request...')
                            ->hint('Maximum 1000 characters'),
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
