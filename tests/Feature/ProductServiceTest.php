<?php

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\Contracts\ProductServiceInterface;
use App\Services\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->repository = app(ProductRepositoryInterface::class);
    $this->service = app(ProductServiceInterface::class);
});

test('service is bound correctly in container', function () {
    expect($this->service)->toBeInstanceOf(ProductServiceInterface::class);
});

test('can get all products through service', function () {
    Product::factory()->count(5)->create();

    $products = $this->service->getAllProducts();

    expect($products)->toHaveCount(5);
});

test('can get a product by id through service', function () {
    $product = Product::factory()->create(['name' => 'Service Test Product']);

    $foundProduct = $this->service->getProductById($product->id);

    expect($foundProduct)
        ->not->toBeNull()
        ->name->toBe('Service Test Product');
});

test('can create a product through service', function () {
    $data = [
        'name' => 'Service Created Product',
        'price' => 150.00,
        'description' => 'Created via service',
        'stock' => 20,
    ];

    $product = $this->service->createProduct($data);

    expect($product)
        ->name->toBe('Service Created Product')
        ->price->toBe('150.00')
        ->stock->toBe(20);

    $this->assertDatabaseHas('products', [
        'name' => 'Service Created Product',
    ]);
});

test('service sets negative stock to zero when creating', function () {
    $data = [
        'name' => 'Test Product',
        'price' => 100.00,
        'stock' => -5,
    ];

    $product = $this->service->createProduct($data);

    expect($product->stock)->toBe(0);
});

test('service throws exception for negative price when creating', function () {
    $data = [
        'name' => 'Test Product',
        'price' => -50.00,
        'stock' => 10,
    ];

    expect(fn () => $this->service->createProduct($data))
        ->toThrow(InvalidArgumentException::class, 'Price must be positive');
});

test('can update a product through service', function () {
    $product = Product::factory()->create(['name' => 'Original']);

    $updated = $this->service->updateProduct($product->id, [
        'name' => 'Updated via Service',
        'price' => 299.99,
    ]);

    expect($updated)->toBeTrue();

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Updated via Service',
    ]);
});

test('service sets negative stock to zero when updating', function () {
    $product = Product::factory()->create(['stock' => 10]);

    $this->service->updateProduct($product->id, ['stock' => -3]);

    $product->refresh();
    expect($product->stock)->toBe(0);
});

test('service throws exception for negative price when updating', function () {
    $product = Product::factory()->create();

    expect(fn () => $this->service->updateProduct($product->id, ['price' => -100]))
        ->toThrow(InvalidArgumentException::class, 'Price must be positive');
});

test('can delete a product through service', function () {
    $product = Product::factory()->create();

    $deleted = $this->service->deleteProduct($product->id);

    expect($deleted)->toBeTrue();

    $this->assertDatabaseMissing('products', [
        'id' => $product->id,
    ]);
});

test('can check if product is in stock', function () {
    $inStockProduct = Product::factory()->create(['stock' => 10]);
    $outOfStockProduct = Product::factory()->create(['stock' => 0]);

    expect($this->service->isInStock($inStockProduct->id))->toBeTrue();
    expect($this->service->isInStock($outOfStockProduct->id))->toBeFalse();
});

test('returns false when checking stock of non-existent product', function () {
    expect($this->service->isInStock(999))->toBeFalse();
});

test('different implementations are loaded based on environment', function () {
    // This test verifies the container resolves the correct implementation
    $service = app(ProductServiceInterface::class);

    if (config('app.env') === 'production') {
        expect($service)->toBeInstanceOf(ProductService::class);
    } else {
        expect($service)->toBeInstanceOf(\App\Services\DevProductService::class);
    }
});
