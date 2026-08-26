<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\SyncStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('sync dashboard displays product sync status', function () {
    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Dashboard Test Product',
        'price' => 150,
        'description' => 'Dashboard test product',
    ]);

    SyncStatus::create([
        'product_id' => $product->id,
        'channel' => 'A',
        'status' => 'success',
        'message' => 'Product synced successfully',
        'synced_at' => now(),
    ]);

    SyncStatus::create([
        'product_id' => $product->id,
        'channel' => 'B',
        'status' => 'failed',
        'message' => 'Channel B unavailable',
        'synced_at' => null,
    ]);

    $response = $this->get('/sync-dashboard');

    $response->assertStatus(200);

    $response->assertSee('Dashboard Test Product');
    $response->assertSee('Channel A');
    $response->assertSee('Channel B');
    $response->assertSee('Success');
    $response->assertSee('Failed');
    $response->assertSee('Channel B unavailable');
});

test('sync dashboard displays empty state when there are no sync records', function () {
    $response = $this->get('/sync-dashboard');

    $response->assertStatus(200);

    $response->assertSee('No synchronization records found.');
});

test('sync dashboard displays syncing status', function () {
    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Syncing Product',
        'price' => 200,
        'description' => 'Product currently syncing',
    ]);

    SyncStatus::create([
        'product_id' => $product->id,
        'channel' => 'A',
        'status' => 'syncing',
        'message' => 'Sync started',
        'synced_at' => null,
    ]);

    $response = $this->get('/sync-dashboard');

    $response->assertStatus(200);
    $response->assertSee('Syncing Product');
    $response->assertSee('Syncing');
    $response->assertSee('Sync started');
});

test('sync dashboard displays multiple products', function () {
    $category = Category::factory()->create();

    $productOne = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'First Product',
        'price' => 100,
        'description' => 'First product',
    ]);

    $productTwo = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Second Product',
        'price' => 200,
        'description' => 'Second product',
    ]);

    SyncStatus::create([
        'product_id' => $productOne->id,
        'channel' => 'A',
        'status' => 'success',
        'message' => 'Product synced successfully',
        'synced_at' => now(),
    ]);

    SyncStatus::create([
        'product_id' => $productTwo->id,
        'channel' => 'B',
        'status' => 'failed',
        'message' => 'Channel unavailable',
        'synced_at' => null,
    ]);

    $response = $this->get('/sync-dashboard');

    $response->assertStatus(200);
    $response->assertSee('First Product');
    $response->assertSee('Second Product');
    $response->assertSee('Channel unavailable');
});