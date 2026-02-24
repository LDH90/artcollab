<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\MultiSelect;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                // DateTimePicker::make('email_verified_at'),
                TextInput::make('phone')
                    ->columnSpan('full'),
                Textarea::make('address')
                    ->columnSpan('full'),
                MultiSelect::make('roles')
                    ->relationship('roles', 'name')
                    ->preload(),
                TextInput::make('password')
                    ->password()
                    // only required when creating a record
                    ->required(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
                    // only include the field when the user actually typed something
                    ->dehydrated(fn ($state) => filled($state))
                    // hash the value if present; returning null is fine because we prevent
                    // dehydration when state is empty
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null),
            ]);
    }
}
