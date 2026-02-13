<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register QdrantService as singleton
        $this->app->singleton(\App\Services\QdrantService::class, function ($app) {
            return new \App\Services\QdrantService();
        });

        // Register OllamaService as singleton
        $this->app->singleton(\App\Services\OllamaService::class, function ($app) {
            return new \App\Services\OllamaService();
        });

        // Register TextService as singleton
        $this->app->singleton(\App\Services\TextService::class, function ($app) {
            return new \App\Services\TextService(
                $app->make(\App\Services\QdrantService::class),
                $app->make(\App\Services\OllamaService::class)
            );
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
