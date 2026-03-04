<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class ArticleStatsWidget extends BaseWidget
{
    public static function canView(): bool
    {
        return auth()->user()->can('View:Article');
    }

    protected function getStats(): array
    {
        $total = Article::count();
        $published = Article::where('is_published', true)->count();
        $draft = $total - $published;
        $thisMonth = Article::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        $publishRate = $total > 0 ? round(($published / $total) * 100, 1) : 0;

        return [
            Stat::make('Total Articles', $total)
                ->description('All articles in the blog')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),

            Stat::make('Published', $published)
                ->description("{$publishRate}% published")
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Drafts', $draft)
                ->description('Not yet published')
                ->descriptionIcon('heroicon-m-pencil')
                ->color('warning'),

            Stat::make('New This Month', $thisMonth)
                ->description('Recent creations')
                ->descriptionIcon('heroicon-m-clock')
                ->color('info'),
        ];
    }
}
