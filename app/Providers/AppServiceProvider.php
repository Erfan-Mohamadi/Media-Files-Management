<?php

namespace App\Providers;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\LaravelModulesServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Ensure the 'files' binding exists before Nwidart Modules uses it
        if (! $this->app->bound('files')) {
            $this->app->singleton('files', function () {
                return new Filesystem;
            });
        }

        // Manually register Nwidart Modules service provider
        $this->app->register(LaravelModulesServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFour();
    }
}
