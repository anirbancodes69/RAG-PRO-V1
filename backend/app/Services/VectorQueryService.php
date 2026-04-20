<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class VectorQueryService
{
    protected $host;

    public function __construct()
    {
        $this->host = config('services.qdrant.host');
    }

    public function search(array $embedding)
    {
        $response = Http::timeout(10)
            ->post($this->host . '/collections/docs/points/search', [
                'vector' => $embedding,
                'limit' => 5,
                'with_payload' => true
            ]);

        if (!$response->successful()) {
            throw new \Exception("Qdrant search failed: " . $response->body());
        }

        return $response->json()['result'];
    }
}