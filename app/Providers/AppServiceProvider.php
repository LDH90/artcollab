<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register the mail namespace for email templates
        View::addNamespace('mail', resource_path('views/emails'));

        // load API routes since there is no RouteServiceProvider
        // mimic the default behaviour of Laravel's api routing
        \Illuminate\Support\Facades\Route::prefix('api')
            ->middleware('api')
            ->group(base_path('routes/api.php'));
    }
}
