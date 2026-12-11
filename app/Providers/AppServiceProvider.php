<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Services\StudentStatisticsService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            StudentStatisticsService::class
        );
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
