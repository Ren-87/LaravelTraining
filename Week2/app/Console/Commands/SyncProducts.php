<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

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

        $response = Http::get('https://fakestoreapi.com/products');

        if (! $response->successful()) {
            $this->error('Failed to fetch products.');

            return Command::FAILURE;
        }

        $products = $response->json();

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['id' => $item['id']],
                [
                    'name' => $item['title'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'category_id' => 1,
                ]
            );
        }

        $this->info(count($products) . ' products synced successfully.');

        return Command::SUCCESS;
    }
}