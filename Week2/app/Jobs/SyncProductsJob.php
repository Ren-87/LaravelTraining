<?php

namespace App\Jobs;

use App\Models\Product;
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
    public function handle(): void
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

            // Validate required fields
            if (
                ! isset($item['id']) ||
                ! isset($item['title']) ||
                ! isset($item['description']) ||
                ! isset($item['price']) ||
                ! is_numeric($item['price'])
            ) {
                $skipped++;

                Log::warning('Skipped malformed product record', [
                    'product' => $item,
                ]);

                continue;
            }

            try {
                Product::updateOrCreate(
                    ['id' => $item['id']],
                    [
                        'name' => $item['title'],
                        'description' => $item['description'],
                        'price' => (float) $item['price'],
                        'category_id' => 1,
                    ]
                );

                $synced++;

            } catch (\Throwable $e) {
                $skipped++;

                Log::error('Failed to sync product', [
                    'product_id' => $item['id'] ?? null,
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