<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Awcodes\Curator\GliderFallback;
use Awcodes\Curator\Facades\Curator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        // Filament::serving(function () {

        //     // Using Vite
        //     Filament::registerViteTheme('resources/css/filament.css');
        // });

        if(env('APP_ENV') === 'production') {

            URL::forceScheme('https');

        }

        Curator::gliderFallbacks([
            GliderFallback::make(key: 'thumbnail')
                ->source('default.png')
                ->alt('')
                ->width(200)
                ->height(200),
        ]);
    }
}
