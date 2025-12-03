<?php

namespace App\Providers;

use Dedoc\Scramble\Scramble;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        // Configure Scramble to only run in local and staging environments
        Scramble::ignoreDefaultRoutes();
        
        Scramble::registerUiRoute(path: 'docs/api')
            ->middleware(['web'])
            ->name('scramble.docs.api');
        
        Scramble::registerJsonSpecificationRoute(path: 'docs/api.json')
            ->middleware(['web']);

        // Only enable Scramble in local and staging environments
        Gate::define('viewApiDocs', function (?object $user = null) {
            return in_array(app()->environment(), ['local', 'staging']);
        });

        // Configure which routes to document
        Scramble::routes(function (Route $route) {
            return Str::startsWith($route->uri, 'api/');
        });
    }
}
