<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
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
        // Throw an error locally if a relationship is loaded inside a loop (N+1),
        // so it gets fixed with with()/withSum() before it reaches production.
        Model::preventLazyLoading(! app()->isProduction());
    }
}
