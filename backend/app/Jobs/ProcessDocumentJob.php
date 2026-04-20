<?php

namespace App\Jobs;

use App\Models\Chunk;
use App\Models\Document;
use App\Services\ChunkingService;
use App\Services\DocumentParserService;
use App\Services\EmbeddingService;
use App\Services\VectorService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

class ProcessDocumentJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Document $doc)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $parser = app(DocumentParserService::class);
        $sanitizer = app(\App\Services\TextSanitizer::class);
        $chunker = app(ChunkingService::class);
        $embedder = app(EmbeddingService::class);
        $vector = app(VectorService::class);

        $text = $parser->parse($this->doc->file_path);
        $text = $sanitizer->clean($text);

        $chunks = $chunker->chunk($text);

        foreach ($chunks as $chunk) {

            $chunk = $sanitizer->clean($chunk);

            if (empty($chunk)) {
                continue;
            }
            
            $embedding = $embedder->embed([$chunk])[0]['embedding'];

            $vectorId = $vector->store($embedding, [
                'text' => $chunk,
                'document_id' => $this->doc->id
            ]);

            Chunk::create([
                'document_id' => $this->doc->id,
                'content' => $chunk,
                'embedding_id' => $vectorId
            ]);
        }

        $this->doc->update(['status' => 'ready']);
    }
}
