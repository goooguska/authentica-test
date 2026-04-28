<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\Repositories as RepositoriesContract;
use App\Contracts\Services as ServicesContract;
use App\Services as Services;
use App\Repositories as Repositories;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->registerRepositories();
        $this->registerServices();
    }

    private function registerRepositories(): void
    {
        $this->app->bind(RepositoriesContract\ProductRepository::class, Repositories\ProductRepository::class);
    }

    private function registerServices(): void
    {
        $this->app->bind(ServicesContract\ProductService::class, Services\ProductService::class);
        $this->app->bind(ServicesContract\ProductCacheService::class, Services\ProductCacheService::class);
    }
}
