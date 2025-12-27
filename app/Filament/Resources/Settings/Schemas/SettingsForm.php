<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Schemas\Components\Section;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SettingsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Company Information')
                    ->description('Manage your company details')
                    ->schema([
                        TextInput::make('company_name')
                            ->label('Company Name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('Phone Number')
                            ->tel()
                            ->maxLength(20),
                        TextInput::make('address')
                            ->label('Address')
                            ->maxLength(255),
                    ]),
                
                Section::make('Social Media Links')
                    ->description('Add your social media profiles')
                    ->schema([
                        TextInput::make('facebook')
                            ->label('Facebook URL')
                            ->url()
                            ->prefix('https://')
                            ->placeholder('facebook.com/...')
                            ->maxLength(255),
                        TextInput::make('instagram')
                            ->label('Instagram URL')
                            ->url()
                            ->prefix('https://')
                            ->placeholder('instagram.com/...')
                            ->maxLength(255),
                        TextInput::make('twitter')
                            ->label('Twitter/X URL')
                            ->url()
                            ->prefix('https://')
                            ->placeholder('twitter.com/...')
                            ->maxLength(255),
                        TextInput::make('linkedin')
                            ->label('LinkedIn URL')
                            ->url()
                            ->prefix('https://')
                            ->placeholder('linkedin.com/company/...')
                            ->maxLength(255),
                    ]),
            ]);
    }
}

