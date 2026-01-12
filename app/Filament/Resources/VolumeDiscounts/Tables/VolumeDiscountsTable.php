<?php

namespace App\Filament\Resources\VolumeDiscounts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Table;

class VolumeDiscountsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('min_quantity')
                    ->label('Min Qty')
                    ->sortable(),
                
                TextColumn::make('max_quantity')
                    ->label('Max Qty')
                    ->formatStateUsing(fn($state) => $state ? $state : '∞')
                    ->sortable(),
                
                TextColumn::make('discount_percent')
                    ->label('Discount')
                    ->formatStateUsing(fn($state) => $state . '%')
                    ->sortable(),
                
                BadgeColumn::make('active')
                    ->getStateUsing(fn($record) => $record->active ? 'Active' : 'Inactive')
                    ->color(fn($state) => $state === 'Active' ? 'success' : 'danger'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
