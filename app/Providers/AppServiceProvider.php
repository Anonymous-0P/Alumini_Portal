<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Institution;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register the current_institution binding
        $this->app->singleton('current_institution', function ($app) {
            // Try to get from request subdomain
            $request = $app->make('request');
            $host = $request->getHost();
            $parts = explode('.', $host);
            $subdomain = count($parts) > 2 ? $parts[0] : null;
            
            if ($subdomain) {
                $institution = Institution::where('subdomain', $subdomain)->first();
                if ($institution) {
                    return $institution->id;
                }
            }
            
            // Fallback to environment variable
            return (int) env('CURRENT_INSTITUTION_ID', 1);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
