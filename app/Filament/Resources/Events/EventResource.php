<?php

namespace App\Filament\Resources\Events;

use App\Models\Event;
use BackedEnum;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\Filter;

class EventResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = Event::class;

    protected static BackedEnum|string|null $navigationIcon = Heroicon::Calendar;
    protected static string|\UnitEnum|null $navigationGroup = 'Events';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'title';

    public static function getPermissionPrefixes(): array
    {
        return [
            'view',
            'view_any',
            'create',
            'update',
            'delete',
            'delete_any',
        ];
    }
    
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('title')
                ->required()
                ->reactive()
                ->afterStateUpdated(fn ($state, $get, $set) => $set('slug', \Illuminate\Support\Str::slug($state)))
                ->unique(ignoreRecord: true),
            TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),
            RichEditor::make('description')
                ->required()
                ->columnSpan('full'),
            TextInput::make('location'),
            DateTimePicker::make('start_date')
                ->required(),
            DateTimePicker::make('end_date'),
            FileUpload::make('image_path')
                ->image()
                ->directory('events')
                ->columnSpan('full'),
            Toggle::make('is_published')->label('Published'),
            DateTimePicker::make('published_at'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('slug')->toggleable(isToggledHiddenByDefault: true),
                ImageColumn::make('image_path')
                    ->label('Image')
                    ->rounded()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('location')->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('start_date')->dateTime()->sortable(),
                TextColumn::make('end_date')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                ToggleColumn::make('is_published')->label('Published')->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
                TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_published')
                    ->label('Publication Status')
                    ->placeholder('All')
                    ->trueLabel('Published')
                    ->falseLabel('Unpublished'),
                Filter::make('start_date')
                    ->form([
                        DatePicker::make('start_from')->label('Start From'),
                        DatePicker::make('start_until')->label('Start Until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['start_from'] ?? null, fn ($q, $date) => $q->whereDate('start_date', '>=', $date))
                            ->when($data['start_until'] ?? null, fn ($q, $date) => $q->whereDate('start_date', '<=', $date));
                    }),
                Filter::make('end_date')
                    ->form([
                        DatePicker::make('end_from')->label('End From'),
                        DatePicker::make('end_until')->label('End Until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['end_from'] ?? null, fn ($q, $date) => $q->whereDate('end_date', '>=', $date))
                            ->when($data['end_until'] ?? null, fn ($q, $date) => $q->whereDate('end_date', '<=', $date));
                    }),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvents::route('/'),
            //'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
