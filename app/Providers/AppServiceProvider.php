<?php

namespace App\Providers;

use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\DevProductRepository;
use App\Repositories\ProductRepository;
use App\Services\Contracts\ProductServiceInterface;
use App\Services\DevProductService;
use App\Services\ProductService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind Repository based on environment
        $this->app->bind(ProductRepositoryInterface::class, function ($app) {
            return config('app.env') === 'production'
                ? new ProductRepository
                : new DevProductRepository;
        });

        // Bind Service based on environment
        $this->app->bind(ProductServiceInterface::class, function ($app) {
            $repository = $app->make(ProductRepositoryInterface::class);

            return config('app.env') === 'production'
                ? new ProductService($repository)
                : new DevProductService($repository);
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
