<?php

namespace App\Console\Commands;

use App\Jobs\SyncProductsJob;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('sync:products')]
#[Description('Dispatch product synchronization job')]
class SyncProducts extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        SyncProductsJob::dispatch();

        $this->info('Product sync job dispatched successfully.');

        return Command::SUCCESS;
    }
}