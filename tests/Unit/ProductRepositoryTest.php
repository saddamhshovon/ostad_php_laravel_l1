<?php

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Use container to get repository instance with proper Laravel context
    $this->repository = app(ProductRepositoryInterface::class);
});

test('can get all products', function () {
    Product::factory()->count(3)->create();

    $products = $this->repository->all();

    expect($products)->toHaveCount(3);
});

test('can find a product by id', function () {
    $product = Product::factory()->create(['name' => 'Test Product']);

    $foundProduct = $this->repository->find($product->id);

    expect($foundProduct)
        ->not->toBeNull()
        ->name->toBe('Test Product');
});

test('returns null when product not found', function () {
    $foundProduct = $this->repository->find(999);

    expect($foundProduct)->toBeNull();
});

test('can create a product', function () {
    $data = [
        'name' => 'New Product',
        'price' => 99.99,
        'description' => 'A new product',
        'stock' => 10,
    ];

    $product = $this->repository->create($data);

    expect($product)
        ->name->toBe('New Product')
        ->price->toBe('99.99')
        ->stock->toBe(10);

    $this->assertDatabaseHas('products', [
        'name' => 'New Product',
        'price' => 99.99,
    ]);
});

test('can update a product', function () {
    $product = Product::factory()->create(['name' => 'Original Name']);

    $updated = $this->repository->update($product->id, [
        'name' => 'Updated Name',
        'price' => 199.99,
    ]);

    expect($updated)->toBeTrue();

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Updated Name',
        'price' => 199.99,
    ]);
});

test('update returns false when product not found', function () {
    $updated = $this->repository->update(999, ['name' => 'Updated']);

    expect($updated)->toBeFalse();
});

test('can delete a product', function () {
    $product = Product::factory()->create();

    $deleted = $this->repository->delete($product->id);

    expect($deleted)->toBeTrue();

    $this->assertDatabaseMissing('products', [
        'id' => $product->id,
    ]);
});

test('delete returns false when product not found', function () {
    $deleted = $this->repository->delete(999);

    expect($deleted)->toBeFalse();
});

test('repository implements interface', function () {
    expect($this->repository)->toBeInstanceOf(ProductRepositoryInterface::class);
});
