<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DevProductRepository implements ProductRepositoryInterface
{
    /**
     * Get all products with development-specific features.
     */
    public function all(): Collection
    {
        Log::debug('DevProductRepository (Development): Fetching all products with cache');

        return Cache::remember('dev_products_all', 60, function () {
            return Product::all();
        });
    }

    /**
     * Find a product by ID with development-specific features.
     */
    public function find(int $id): ?Product
    {
        Log::debug("DevProductRepository (Development): Finding product with ID: {$id}");

        return Cache::remember("dev_product_{$id}", 60, function () use ($id) {
            return Product::find($id);
        });
    }

    /**
     * Create a new product with development logging.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Product
    {
        Log::debug('DevProductRepository (Development): Creating product with detailed logging', [
            'data' => $data,
            'timestamp' => now(),
            'memory_usage' => memory_get_usage(true),
        ]);

        $product = Product::create($data);

        Cache::forget('dev_products_all');

        return $product;
    }

    /**
     * Update a product with development logging.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(int $id, array $data): bool
    {
        Log::debug("DevProductRepository (Development): Updating product {$id}", [
            'data' => $data,
            'timestamp' => now(),
        ]);

        $product = Product::find($id);

        if (! $product) {
            Log::warning("DevProductRepository: Product {$id} not found for update");

            return false;
        }

        $result = $product->update($data);

        Cache::forget('dev_products_all');
        Cache::forget("dev_product_{$id}");

        return $result;
    }

    /**
     * Delete a product with development logging.
     */
    public function delete(int $id): bool
    {
        Log::debug("DevProductRepository (Development): Deleting product {$id}");

        $product = Product::find($id);

        if (! $product) {
            Log::warning("DevProductRepository: Product {$id} not found for deletion");

            return false;
        }

        $result = $product->delete();

        Cache::forget('dev_products_all');
        Cache::forget("dev_product_{$id}");

        return $result;
    }
}
