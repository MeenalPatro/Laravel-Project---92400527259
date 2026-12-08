<?php

namespace App\Providers;

use App\Services\Dns\DnsProviderInterface;
use App\Services\Dns\LocalDatabaseDnsProvider;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(DnsProviderInterface::class, LocalDatabaseDnsProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
