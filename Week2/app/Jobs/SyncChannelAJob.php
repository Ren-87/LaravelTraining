<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\SyncStatus;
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

        SyncStatus::updateOrCreate(
            [
                'product_id' => $product->id,
                'channel' => 'A',
            ],
            [
                'status' => 'syncing',
                'message' => 'Sync started',
                'synced_at' => null,
            ]
        );

        $log->info('Channel A sync started', [
            'product_id' => $product->id,
            'channel' => 'A',
        ]);

        try {
            $response = Http::timeout(10)->post(
                'http://127.0.0.1:8000/api/v1/channels/a/products',
                [
                    'name' => $product->name,
                    'price' => $product->price,
                ]
            );

            if (! $response->successful()) {
                SyncStatus::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'channel' => 'A',
                    ],
                    [
                        'status' => 'failed',
                        'message' => 'Channel A returned HTTP ' . $response->status(),
                        'synced_at' => null,
                    ]
                );

                $log->error('Channel A sync failed', [
                    'product_id' => $product->id,
                    'channel' => 'A',
                    'status' => $response->status(),
                ]);

                throw new \Exception(
                    'Channel A request failed with status: ' . $response->status()
                );
            }

            SyncStatus::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'channel' => 'A',
                ],
                [
                    'status' => 'success',
                    'message' => 'Product synced successfully',
                    'synced_at' => now(),
                ]
            );

            $log->info('Channel A sync successful', [
                'product_id' => $product->id,
                'channel' => 'A',
                'response' => $response->json(),
            ]);

        } catch (\Throwable $e) {

            SyncStatus::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'channel' => 'A',
                ],
                [
                    'status' => 'failed',
                    'message' => $e->getMessage(),
                    'synced_at' => null,
                ]
            );

            throw $e;
        }
    }
}