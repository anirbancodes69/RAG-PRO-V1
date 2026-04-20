<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('rag:init-vector-db')]
#[Description('Initialize Qdrant collection')]
class InitVectorDB extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $response = app(\App\Services\VectorService::class)->createCollection();

        if ($response->successful()) {
            $this->info('✅ Qdrant collection created successfully');
        } else {
            $this->error('❌ Failed to create collection');
            $this->error($response->body());
        }
    }
}
