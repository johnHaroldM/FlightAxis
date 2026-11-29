<?php

namespace App\Providers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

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
        // Debug mode shows stack traces, queries and configuration to anyone who triggers an error.
        // Never allow it in production, even if APP_DEBUG=true was left in the server's .env.
        if ($this->app->isProduction() && config('app.debug')) {
            config(['app.debug' => false]);
            Log::warning('APP_DEBUG=true was ignored because APP_ENV=production. Set APP_DEBUG=false in .env.');
        }
    }
}
