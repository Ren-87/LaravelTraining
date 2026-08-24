<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

test('products api rejects unauthenticated users', function () {
    $response = $this->getJson('/api/v1/products');

    $response->assertStatus(401);
});

test('products api returns a successful response for authenticated users', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->getJson('/api/v1/products');

    $response->assertStatus(200);
});

test('product api returns a single product for authenticated users', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $product = Product::factory()->create();

    $response = $this->getJson("/api/v1/products/{$product->id}");

    $response->assertStatus(200);
});

test('product api returns 404 for missing product', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->getJson('/api/v1/products/999999');

    $response->assertStatus(404);
});

test('authenticated user can create a product', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $category = Category::factory()->create([
        'user_id' => $user->id,
    ]);

    $response = $this->postJson('/api/v1/products', [
        'category_id' => $category->id,
        'name' => 'Test Product',
        'description' => 'Test product description',
        'price' => 100,
    ]);

    $response->assertStatus(201);

    $this->assertDatabaseHas('products', [
        'name' => 'Test Product',
        'price' => 100,
    ]);
});

test('product creation fails with validation errors', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/products', []);

    $response->assertStatus(422);

    $response->assertJsonValidationErrors([
        'category_id',
        'name',
        'description',
        'price',
    ]);
});

test('authenticated user can update a product', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $product = Product::factory()->create();

    $response = $this->putJson("/api/v1/products/{$product->id}", [
        'name' => 'Updated Product',
        'description' => 'Updated description',
        'price' => 200,
    ]);

    $response->assertStatus(200);

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Updated Product',
        'price' => 200,
    ]);
});

test('authenticated user can delete a product', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $product = Product::factory()->create();

    $response = $this->deleteJson("/api/v1/products/{$product->id}");

    $response->assertStatus(200);

    $this->assertDatabaseMissing('products', [
        'id' => $product->id,
    ]);
});