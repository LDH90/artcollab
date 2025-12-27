<?php

namespace App\Filament\Widgets;

use App\Models\ClientRequest;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentRequests extends BaseWidget
{
    protected static ?string $heading = '🔔 Recent Requests';
    
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    protected function getTableQuery(): Builder
    {
        return ClientRequest::query()
            ->latest('created_at')
            ->limit(5);
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('name')
                ->label('Client Name')
                ->icon('heroicon-o-user')
                ->weight('bold'),
            TextColumn::make('email')
                ->label('Email')
                ->icon('heroicon-o-envelope')
                ->copyable(),
            TextColumn::make('request_type')
                ->label('Type')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'custom-design' => 'info',
                    'consultation' => 'success',
                    'bulk-order' => 'warning',
                    'other' => 'gray',
                    default => 'primary',
                })
                ->formatStateUsing(fn (string $state): string => ucfirst(str_replace('-', ' ', $state)))
                ->icon('heroicon-o-tag'),
            TextColumn::make('status')
                ->label('Status')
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
                }),
            TextColumn::make('created_at')
                ->label('Received')
                ->dateTime('M d, H:i')
                ->sortable()
                ->icon('heroicon-o-calendar'),
        ];
    }
}
