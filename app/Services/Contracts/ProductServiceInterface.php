<?php

namespace App\Services\Contracts;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface ProductServiceInterface
{
    /**
     * Get all products.
     */
    public function getAllProducts(): Collection;

    /**
     * Get a product by ID.
     */
    public function getProductById(int $id): ?Product;

    /**
     * Create a new product.
     *
     * @param  array<string, mixed>  $data
     */
    public function createProduct(array $data): Product;

    /**
     * Update a product.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateProduct(int $id, array $data): bool;

    /**
     * Delete a product.
     */
    public function deleteProduct(int $id): bool;

    /**
     * Check if a product is in stock.
     */
    public function isInStock(int $id): bool;
}
