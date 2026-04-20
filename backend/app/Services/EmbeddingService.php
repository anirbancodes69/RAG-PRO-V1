<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EmbeddingService
{
    public function embed(array $texts)
    {
        return Http::withToken(config('services.openai.key'))
            ->post('https://api.openai.com/v1/embeddings', [
                'model' => 'text-embedding-3-large',
                'input' => $texts
            ])
            ->json()['data'];
    }

    public function embedQuery(string $text)
    {
        $response = Http::withToken(config('services.openai.key'))
            ->timeout(15)
            ->post('https://api.openai.com/v1/embeddings', [
                'model' => 'text-embedding-3-large',
                'input' => $text
            ]);

        if (!$response->successful()) {
            throw new \Exception("Query embedding failed: " . $response->body());
        }

        return $response->json()['data'][0]['embedding'];
    }
}