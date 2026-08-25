<?php

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncChannelAJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public function backoff(): array
    {
        return [10, 20, 40];
    }

    public function __construct(
        public int $productId
    ) {
    }

    public function handle(): void
    {
        $product = Product::findOrFail($this->productId);

        $log = Log::channel('sync');

        $log->info('Channel A sync started', [
            'product_id' => $product->id,
            'channel' => 'A',
        ]);

        $response = Http::timeout(10)->post(
            'http://127.0.0.1:8000/api/v1/channels/a/products',
            [
                'name' => $product->name,
                'price' => $product->price,
            ]
        );

        if (! $response->successful()) {
            $log->error('Channel A sync failed', [
                'product_id' => $product->id,
                'channel' => 'A',
                'status' => $response->status(),
            ]);

            throw new \Exception(
                'Channel A request failed with status: ' . $response->status()
            );
        }

        $log->info('Channel A sync successful', [
            'product_id' => $product->id,
            'channel' => 'A',
            'response' => $response->json(),
        ]);
    }
}