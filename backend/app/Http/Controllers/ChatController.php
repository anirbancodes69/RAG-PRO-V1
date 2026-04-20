<?php

namespace App\Http\Controllers;

use App\Services\EmbeddingService;
use App\Services\LLMService;
use App\Services\VectorQueryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function ask(Request $request)
    {
        $question = $request->input('question');

        $embedder = app(EmbeddingService::class);
        $vectorSearch = app(VectorQueryService::class);
        $llm = app(LLMService::class);

        // 1. Convert question to embedding
        $queryEmbedding = $embedder->embedQuery($question);

        // 2. Search Qdrant
        $results = $vectorSearch->search($queryEmbedding);

        Log::info('Scores:', collect($results)->pluck('score')->toArray());

        // 3. Build context
        $filtered = collect($results)
            ->filter(fn($r) => $r['score'] > 0.2) // start low, tune later
            ->take(3);

        $context = $filtered
            ->pluck('payload.text')
            ->implode("\n\n");

        // 4. Safety fallback
        if (empty($context)) {
            return response()->json([
                'answer' => "No relevant data found.",
                'sources' => []
            ]);
        }

        // 5. Generate answer
        $answer = $llm->answer($question, $context);

        return response()->json([
            'answer' => $answer,
            'sources' => $results
        ]);
    }
}