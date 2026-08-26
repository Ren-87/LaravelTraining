<?php

namespace App\Jobs;

use App\Jobs\SyncChannelAJob;
use App\Jobs\SyncChannelBJob;
use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SyncCatalogJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public function backoff(): array
    {
        return [10, 20, 40];
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $log = Log::channel('sync');

        $log->info('SyncCatalogJob started');

        $products = Product::query()
            ->select('id')
            ->get();

        $dispatched = 0;

        foreach ($products as $product) {

            // Channel A is dispatched independently.
            SyncChannelAJob::dispatch($product->id);

            // Channel B is dispatched independently.
            SyncChannelBJob::dispatch($product->id);

            $dispatched++;
        }

        $log->info('SyncCatalogJob completed', [
            'products' => $products->count(),
            'dispatched_products' => $dispatched,
        ]);
    }
}