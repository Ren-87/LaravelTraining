<?php

use App\Jobs\SyncChannelAJob;
use App\Jobs\SyncChannelBJob;
use App\Models\Category;
use App\Models\Product;
use App\Models\SyncStatus;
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

test('channel A job has retry and exponential backoff configured', function () {
    $job = new SyncChannelAJob(1);

    expect($job->tries)->toBe(3);
    expect($job->backoff())->toBe([10, 20, 40]);
});

test('channel A logs product sync success', function () {
    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Test Product',
        'price' => 100,
        'description' => 'Test product description',
    ]);

    Http::fake([
        'http://127.0.0.1:8000/api/v1/channels/a/products' => Http::response([
            'success' => true,
            'channel' => 'Channel A',
        ], 200),
    ]);

    (new SyncChannelAJob($product->id))->handle();

    $logFile = storage_path(
        'logs/sync-' . now()->format('Y-m-d') . '.log'
    );

    expect(file_exists($logFile))->toBeTrue();

    $logContent = file_get_contents($logFile);

    expect($logContent)
        ->toContain('Channel A sync successful')
        ->toContain('"product_id":' . $product->id)
        ->toContain('"channel":"A"');
});

test('channel A stores successful sync status in database', function () {
    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Channel A Database Test',
        'price' => 300,
        'description' => 'Testing Channel A database status',
    ]);

    Http::fake([
        'http://127.0.0.1:8000/api/v1/channels/a/products' => Http::response([
            'success' => true,
            'channel' => 'Channel A',
        ], 200),
    ]);

    (new SyncChannelAJob($product->id))->handle();

    expect(
        SyncStatus::where('product_id', $product->id)
            ->where('channel', 'A')
            ->value('status')
    )->toBe('success');
});

test('channel B stores successful sync status in database', function () {
    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Channel B Database Test',
        'price' => 400,
        'description' => 'Testing Channel B database status',
    ]);

    Http::fake([
        'http://127.0.0.1:8000/api/v1/channels/b/products' => Http::response([
            'status' => 'accepted',
            'platform' => 'Channel B',
        ], 200),
    ]);

    (new SyncChannelBJob($product->id))->handle();

    expect(
        SyncStatus::where('product_id', $product->id)
            ->where('channel', 'B')
            ->value('status')
    )->toBe('success');
});

test('channel B job has retry and exponential backoff configured', function () {
    $job = new SyncChannelBJob(1);

    expect($job->tries)->toBe(3);
    expect($job->backoff())->toBe([10, 20, 40]);
});