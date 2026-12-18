<?php

namespace App\Providers;

use App\Auth\LoginUserProvider;
use Illuminate\Support\Facades\Auth;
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
        // Debug page membocorkan konfigurasi; di produksi selalu mati walau .env salah.
        if ($this->app->isProduction()) {
            config(['app.debug' => false]);
        }

        Auth::provider('login', fn ($app, array $config) => new LoginUserProvider($app['hash'], $config['model']));
    }
}
