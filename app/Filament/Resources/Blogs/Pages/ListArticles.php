<?php

namespace App\Filament\Resources\Blogs\Pages;

use App\Filament\Resources\Blogs\ArticleResource;
use App\Filament\Widgets\ArticleStatsWidget;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListArticles extends ListRecords
{
    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            ArticleStatsWidget::class,
        ];
    }

}
