<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\Contracts\ProductServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class DevProductService implements ProductServiceInterface
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository
    ) {}

    /**
     * Get all products with development features.
     */
    public function getAllProducts(): Collection
    {
        Log::debug('DevProductService (Development): Getting all products with profiling');

        $startTime = microtime(true);
        $products = $this->productRepository->all();
        $endTime = microtime(true);

        Log::debug('DevProductService: Query took '.($endTime - $startTime).' seconds', [
            'count' => $products->count(),
            'memory' => memory_get_usage(true),
        ]);

        return $products;
    }

    /**
     * Get a product by ID with development features.
     */
    public function getProductById(int $id): ?Product
    {
        Log::debug("DevProductService (Development): Getting product {$id} with profiling");

        $startTime = microtime(true);
        $product = $this->productRepository->find($id);
        $endTime = microtime(true);

        Log::debug('DevProductService: Query took '.($endTime - $startTime).' seconds');

        return $product;
    }

    /**
     * Create a new product with enhanced development logging.
     *
     * @param  array<string, mixed>  $data
     */
    public function createProduct(array $data): Product
    {
        Log::debug('DevProductService (Development): Creating product with validation', [
            'data' => $data,
            'validation_time' => now(),
        ]);

        // Business logic with development warnings
        if (isset($data['stock']) && $data['stock'] < 0) {
            Log::warning('DevProductService: Negative stock detected, setting to 0', $data);
            $data['stock'] = 0;
        }

        if (isset($data['price']) && $data['price'] < 0) {
            Log::error('DevProductService: Negative price detected', $data);
            throw new \InvalidArgumentException('Price must be positive');
        }

        // Additional development checks
        if (! isset($data['name']) || empty($data['name'])) {
            Log::warning('DevProductService: Product created without name');
        }

        return $this->productRepository->create($data);
    }

    /**
     * Update a product with enhanced development logging.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateProduct(int $id, array $data): bool
    {
        Log::debug("DevProductService (Development): Updating product {$id}", [
            'changes' => $data,
            'timestamp' => now(),
        ]);

        // Business logic with development warnings
        if (isset($data['stock']) && $data['stock'] < 0) {
            Log::warning("DevProductService: Negative stock for product {$id}, setting to 0");
            $data['stock'] = 0;
        }

        if (isset($data['price']) && $data['price'] < 0) {
            Log::error("DevProductService: Negative price for product {$id}");
            throw new \InvalidArgumentException('Price must be positive');
        }

        return $this->productRepository->update($id, $data);
    }

    /**
     * Delete a product with development confirmation.
     */
    public function deleteProduct(int $id): bool
    {
        Log::debug("DevProductService (Development): Deleting product {$id}");

        $product = $this->productRepository->find($id);

        if ($product) {
            Log::debug("DevProductService: Deleting product '{$product->name}' with {$product->stock} items in stock");
        }

        return $this->productRepository->delete($id);
    }

    /**
     * Check if a product is in stock with development logging.
     */
    public function isInStock(int $id): bool
    {
        Log::debug("DevProductService (Development): Checking stock for product {$id}");

        $product = $this->productRepository->find($id);

        if ($product) {
            Log::debug("DevProductService: Product {$id} has {$product->stock} items in stock");
        } else {
            Log::warning("DevProductService: Product {$id} not found for stock check");
        }

        return $product && $product->stock > 0;
    }
}
