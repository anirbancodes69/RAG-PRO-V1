<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Ramsey\Uuid\Uuid;

class VectorService
{
    protected $host;

    public function __construct()
    {
        $this->host = config('services.qdrant.host');
    }

    public function createCollection()
    {
        return Http::put($this->host . '/collections/docs', [
            'vectors' => [
                'size' => 3072,
                'distance' => 'Cosine'
            ]
        ]);
    }

    public function store($embedding, $payload)
    {
        $id = Uuid::uuid4()->toString(); // ✅ valid UUID

        $response = Http::timeout(10)
        ->put($this->host . '/collections/docs/points?wait=true', [
            'points' => [
                [
                    'id' => $id,
                    'vector' => $embedding,
                    'payload' => $payload
                ]
            ]
        ]);

        if (!$response->successful()) {
            Log::error('Qdrant insert failed', [
                'response' => $response->body()
            ]);

            throw new \Exception("Qdrant insert failed");
        }

        Log::info('Qdrant insert success');

        return $id;
    }

    public function deleteCollection(string $collection = 'docs')
    {
        $response = Http::timeout(10)
            ->delete($this->host . "/collections/{$collection}");

        if (!$response->successful()) {
            Log::error('Qdrant delete collection failed', [
                'collection' => $collection,
                'response' => $response->body()
            ]);

            throw new \Exception("Failed to delete collection: {$collection}");
        }

        Log::info("Qdrant collection deleted: {$collection}");

        return true;
    }
}