<?php

use App\Jobs\SyncChannelAJob;
use App\Jobs\SyncChannelBJob;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('channel A failure does not prevent channel B from syncing', function () {
    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Test Product',
        'price' => 100,
        'description' => 'Test product description',
    ]);

    Http::fake([
        'http://127.0.0.1:8000/api/v1/channels/a/products' => Http::response([
            'success' => false,
            'message' => 'Channel A is unavailable',
        ], 503),

        'http://127.0.0.1:8000/api/v1/channels/b/products' => Http::response([
            'status' => 'accepted',
            'platform' => 'Channel B',
        ], 200),
    ]);

    try {
        (new SyncChannelAJob($product->id))->handle();
    } catch (\Throwable $e) {
        // Channel A is expected to fail.
    }

    (new SyncChannelBJob($product->id))->handle();

    Http::assertSent(function ($request) {
        return str_contains(
            $request->url(),
            '/channels/a/products'
        );
    });

    Http::assertSent(function ($request) {
        return str_contains(
            $request->url(),
            '/channels/b/products'
        );
    });
});