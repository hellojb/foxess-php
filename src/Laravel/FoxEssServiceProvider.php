<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Laravel;

use Illuminate\Support\ServiceProvider;
use Hellojb\Foxess\Contracts\TokenStorageInterface;
use Hellojb\Foxess\FoxEss;
use Hellojb\Foxess\Laravel\Storage\CacheTokenStorage;

class FoxEssServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/config/foxess.php',
            'foxess'
        );

        $this->app->singleton(TokenStorageInterface::class, function ($app) {
            return new CacheTokenStorage(
                $app['cache']->store(config('foxess.token_cache_store', null)),
                config('foxess.token_cache_key', 'foxess_token')
            );
        });

        $this->app->singleton(FoxEss::class, function ($app) {
            $config = [
                'base_url' => config('foxess.base_url', 'https://www.foxesscloud.com/'),
                'client_id' => config('foxess.client_id'),
                'client_secret' => config('foxess.client_secret'),
                'redirect_uri' => config('foxess.redirect_uri'),
                'scopes' => config('foxess.scopes', ['data_access']),
            ];

            $storage = $app->make(TokenStorageInterface::class);

            return new FoxEss($config, $storage);
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/config/foxess.php' => config_path('foxess.php'),
            ], 'foxess-config');
        }
    }
}