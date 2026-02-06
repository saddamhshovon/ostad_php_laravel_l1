<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class ProductRepository implements ProductRepositoryInterface
{
    /**
     * Get all products from database.
     */
    public function all(): Collection
    {
        Log::info('ProductRepository (Production): Fetching all products');

        return Product::all();
    }

    /**
     * Find a product by ID from database.
     */
    public function find(int $id): ?Product
    {
        Log::info("ProductRepository (Production): Finding product with ID: {$id}");

        return Product::find($id);
    }

    /**
     * Create a new product in database.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Product
    {
        Log::info('ProductRepository (Production): Creating new product', $data);

        return Product::create($data);
    }

    /**
     * Update a product in database.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(int $id, array $data): bool
    {
        Log::info("ProductRepository (Production): Updating product with ID: {$id}", $data);

        $product = Product::find($id);

        if (! $product) {
            return false;
        }

        return $product->update($data);
    }

    /**
     * Delete a product from database.
     */
    public function delete(int $id): bool
    {
        Log::info("ProductRepository (Production): Deleting product with ID: {$id}");

        $product = Product::find($id);

        if (! $product) {
            return false;
        }

        return $product->delete();
    }
}
