<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    /**
     * The interval at which the widget should poll for updates.
     * Set to null to disable polling, or use a value such as '10s'.
     *
     * @var ?string
     */
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        return [
            // user verification KPIs
            Stat::make('Total Users', User::count())
                ->description('All registered users')
                ->color('primary'),

            Stat::make('Verified Users', User::whereNotNull('email_verified_at')->count())
                ->description('Email verified')
                ->color('success'),

            Stat::make('Non‑Verified Users', User::whereNull('email_verified_at')->count())
                ->description('Awaiting verification')
                ->color('danger'),

            Stat::make('Verification Rate', function () {
                $total = User::count();
                if ($total === 0) {
                    return '0%';
                }
                $verified = User::whereNotNull('email_verified_at')->count();
                return round(($verified / $total) * 100, 1).'%';
            })
                ->description('Percentage verified')
                ->color('warning'),

            Stat::make('Rejected Users', function () {
                // some installations may not have this column on users table
                if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'rejection_reason')) {
                    return 0;
                }

                return User::whereNotNull('rejection_reason')->count();
            })
                ->description('Manually rejected')
                ->color('secondary'),

            // existing stats
            Stat::make('Articles', Article::count())
                ->description('Total published articles')
                ->color('primary'),

            Stat::make('Events', \App\Models\Event::count())
                ->description('Scheduled events')
                ->color('info'),

            // newly added entity counts
            Stat::make('Artists', \App\Models\Artist::count())
                ->description('Registered artists')
                ->color('secondary'),

            Stat::make('Brands', \App\Models\Brand::count())
                ->description('Defined brands')
                ->color('warning'),

            Stat::make('Partners', \App\Models\Partner::count())
                ->description('Active partners')
                ->color('success'),

            Stat::make('Institutions', \App\Models\CulturalInstitution::count())
                ->description('Cultural institutions')
                ->color('tertiary'),

            Stat::make('Organizers', \App\Models\EventOrganizer::count())
                ->description('Event organizers')
                ->color('info'),

            Stat::make('Service Providers', \App\Models\ServiceProvider::count())
                ->description('Available service providers')
                ->color('danger'),
        ];
    }
}
