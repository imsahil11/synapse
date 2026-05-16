<?php

namespace App\Providers;

use App\Auth\CachedUserProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Replace the default Eloquent user provider with our caching wrapper.
        // retrieveById() is called on every authenticated request to load the
        // current user from their session ID — caching it eliminates one
        // ~200 ms remote DB query per page load.
        Auth::provider('cached-eloquent', function ($app, array $config) {
            return new CachedUserProvider(
                $app['hash'],
                $config['model']
            );
        });
    }
}
