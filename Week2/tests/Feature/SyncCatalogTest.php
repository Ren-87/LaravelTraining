<?php

use App\Jobs\SyncCatalogJob;
use App\Jobs\SyncChannelAJob;
use App\Jobs\SyncChannelBJob;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;

uses(RefreshDatabase::class);

test('sync catalog dispatches both channel jobs for every product', function () {
    $category = Category::factory()->create();

    Product::factory()->count(3)->create([
        'category_id' => $category->id,
    ]);

    Bus::fake();

    (new SyncCatalogJob())->handle();

    Bus::assertDispatched(SyncChannelAJob::class, 3);

    Bus::assertDispatched(SyncChannelBJob::class, 3);
});

test('sync catalog dispatches channel jobs independently for each product', function () {
    $category = Category::factory()->create();

    $products = Product::factory()->count(2)->create([
        'category_id' => $category->id,
    ]);

    Bus::fake();

    (new SyncCatalogJob())->handle();

    foreach ($products as $product) {
        Bus::assertDispatched(
            SyncChannelAJob::class,
            function ($job) use ($product) {
                return $job->productId === $product->id;
            }
        );

        Bus::assertDispatched(
            SyncChannelBJob::class,
            function ($job) use ($product) {
                return $job->productId === $product->id;
            }
        );
    }
});