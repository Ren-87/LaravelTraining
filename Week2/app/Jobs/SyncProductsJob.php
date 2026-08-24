<?php

namespace App\Jobs;

use App\Models\Product;
use App\Services\ProductSanitizer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncProductsJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public $backoff = 10;

    /**
     * Execute the job.
     */
    public function handle(ProductSanitizer $sanitizer): void
    {
        Log::info('SyncProductsJob started');

        $response = Http::timeout(10)
            ->get('https://fakestoreapi.com/products');

        if (! $response->successful()) {
            Log::error('Product sync API request failed', [
                'status' => $response->status(),
            ]);

            throw new \Exception(
                'External API request failed with status: ' . $response->status()
            );
        }

        $products = $response->json();

        $synced = 0;
        $skipped = 0;

        foreach ($products as $item) {
            $product = $sanitizer->sanitize($item);

            if ($product === null) {
                $skipped++;

                Log::warning('Skipped malformed product record', [
                    'product' => $item,
                ]);

                continue;
            }

            try {
                Product::updateOrCreate(
                    ['id' => $product['id']],
                    [
                        'name' => $product['name'],
                        'description' => $product['description'],
                        'price' => $product['price'],
                        'category_id' => 1,
                    ]
                );

                $synced++;

            } catch (\Throwable $e) {
                $skipped++;

                Log::error('Failed to sync product', [
                    'product_id' => $product['id'] ?? null,
                    'error' => $e->getMessage(),
                ]);

                continue;
            }
        }

        Log::info('SyncProductsJob completed', [
            'synced' => $synced,
            'skipped' => $skipped,
        ]);
    }
}