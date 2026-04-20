<?php

namespace App\Console\Commands;

use App\Services\VectorService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('rag:delete-collection {name=docs}')]
#[Description('Delete a Qdrant collection')]
class DeleteVectorCollection extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');

        try {
            app(VectorService::class)->deleteCollection($name);

            $this->info("✅ Collection '{$name}' deleted");
        } catch (\Exception $e) {
            $this->error("❌ Failed: " . $e->getMessage());
        }
    }
}
