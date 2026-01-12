<?php

namespace App\Filament\Resources\ClientRequests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SearchFilter;
use Filament\Tables\Table;

class ClientRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                TextColumn::make('name')
                    ->label('Client Name')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-user')
                    ->weight('bold'),
                TextColumn::make('email')
                    ->label('Email Address')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-envelope')
                    ->copyable()
                    ->copyableState(fn (string $state): string => "{$state}"),
                TextColumn::make('phone')
                    ->label('Phone Number')
                    ->searchable()
                    ->icon('heroicon-o-phone')
                    ->copyable(),
                TextColumn::make('request_type')
                    ->label('Request Type')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'custom-design' => 'info',
                        'consultation' => 'success',
                        'bulk-order' => 'warning',
                        'quote_request' => 'warning',
                        'pricing_order' => 'info',
                        'other' => 'gray',
                        default => 'primary',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst(str_replace('-', ' ', str_replace('_', ' ', $state))))
                    ->icon('heroicon-o-tag'),
                TextColumn::make('order_details.product')
                    ->label('Product')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('order_details.total')
                    ->label('Total Price')
                    ->formatStateUsing(fn ($state): string => $state ? '€' . number_format((float)$state, 2) : 'N/A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('status')
                    ->label('Status')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'in_progress' => 'info',
                        'completed' => 'success',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'pending' => 'heroicon-o-clock',
                        'in_progress' => 'heroicon-o-arrow-path',
                        'completed' => 'heroicon-o-check-circle',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->weight('bold'),
                TextColumn::make('created_at')
                    ->label('Submitted Date')
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->icon('heroicon-o-calendar')
                    ->tooltip(fn (TextColumn $column): ?string => $column->getState()),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Filter by Status')
                    ->options([
                        'pending' => 'Pending',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                    ])
                    ->indicator('Status'),
                SelectFilter::make('request_type')
                    ->label('Filter by Request Type')
                    ->options([
                        'custom-design' => 'Custom Design',
                        'consultation' => 'Consultation',
                        'bulk-order' => 'Bulk Order',
                        'other' => 'Other',
                    ])
                    ->indicator('Type'),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Edit'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50, 100]);
    }
}
