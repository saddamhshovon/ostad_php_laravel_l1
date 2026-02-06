<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\Contracts\ProductServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class ProductService implements ProductServiceInterface
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository
    ) {}

    /**
     * Get all products.
     */
    public function getAllProducts(): Collection
    {
        Log::info('ProductService (Production): Getting all products');

        return $this->productRepository->all();
    }

    /**
     * Get a product by ID.
     */
    public function getProductById(int $id): ?Product
    {
        Log::info("ProductService (Production): Getting product {$id}");

        return $this->productRepository->find($id);
    }

    /**
     * Create a new product with business logic.
     *
     * @param  array<string, mixed>  $data
     */
    public function createProduct(array $data): Product
    {
        Log::info('ProductService (Production): Creating product');

        // Business logic: Ensure stock is not negative
        if (isset($data['stock']) && $data['stock'] < 0) {
            $data['stock'] = 0;
        }

        // Business logic: Ensure price is positive
        if (isset($data['price']) && $data['price'] < 0) {
            throw new \InvalidArgumentException('Price must be positive');
        }

        return $this->productRepository->create($data);
    }

    /**
     * Update a product with business logic.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateProduct(int $id, array $data): bool
    {
        Log::info("ProductService (Production): Updating product {$id}");

        // Business logic: Ensure stock is not negative
        if (isset($data['stock']) && $data['stock'] < 0) {
            $data['stock'] = 0;
        }

        // Business logic: Ensure price is positive
        if (isset($data['price']) && $data['price'] < 0) {
            throw new \InvalidArgumentException('Price must be positive');
        }

        return $this->productRepository->update($id, $data);
    }

    /**
     * Delete a product.
     */
    public function deleteProduct(int $id): bool
    {
        Log::info("ProductService (Production): Deleting product {$id}");

        return $this->productRepository->delete($id);
    }

    /**
     * Check if a product is in stock.
     */
    public function isInStock(int $id): bool
    {
        $product = $this->productRepository->find($id);

        return $product && $product->stock > 0;
    }
}
