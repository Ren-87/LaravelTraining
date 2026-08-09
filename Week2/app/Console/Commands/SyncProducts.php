<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

#[Signature('sync:products')]
#[Description('Sync products from external API')]
class SyncProducts extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Fetching products from external API...');

        $response = Http::timeout(10)
            ->get('https://fakestoreapi.com/products');

        if (! $response->successful()) {
            $this->error('Failed to fetch products.');

            Log::error('Product sync API request failed', [
                'status' => $response->status(),
            ]);

            return Command::FAILURE;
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

        $this->info("Products synced: {$synced}");
        $this->warn("Products skipped: {$skipped}");

        return Command::SUCCESS;
    }
}