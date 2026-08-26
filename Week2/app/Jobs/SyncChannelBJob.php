<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\SyncStatus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncChannelBJob implements ShouldQueue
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
                'channel' => 'B',
            ],
            [
                'status' => 'syncing',
                'message' => 'Sync started',
                'synced_at' => null,
            ]
        );

        $log->info('Channel B sync started', [
            'product_id' => $product->id,
            'channel' => 'B',
        ]);

        try {
            $response = Http::timeout(10)->post(
                'http://127.0.0.1:8000/api/v1/channels/b/products',
                [
                    'name' => $product->name,
                    'price' => $product->price,
                ]
            );

            if (! $response->successful()) {
                SyncStatus::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'channel' => 'B',
                    ],
                    [
                        'status' => 'failed',
                        'message' => 'Channel B returned HTTP ' . $response->status(),
                        'synced_at' => null,
                    ]
                );

                $log->error('Channel B sync failed', [
                    'product_id' => $product->id,
                    'channel' => 'B',
                    'status' => $response->status(),
                ]);

                throw new \Exception(
                    'Channel B request failed with status: ' . $response->status()
                );
            }

            SyncStatus::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'channel' => 'B',
                ],
                [
                    'status' => 'success',
                    'message' => 'Product synced successfully',
                    'synced_at' => now(),
                ]
            );

            $log->info('Channel B sync successful', [
                'product_id' => $product->id,
                'channel' => 'B',
                'response' => $response->json(),
            ]);

        } catch (\Throwable $e) {

            SyncStatus::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'channel' => 'B',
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