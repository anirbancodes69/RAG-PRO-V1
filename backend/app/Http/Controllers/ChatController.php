<?php

namespace App\Http\Controllers;

use App\Services\EmbeddingService;
use App\Services\LLMService;
use App\Services\VectorQueryService;
use App\Services\KeywordSearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function ask(Request $request)
    {
        $question = $request->input('question');

        if (!$question) {
            return response()->json([
                'answer' => 'Question is required',
                'sources' => []
            ], 400);
        }

        $embedder = app(EmbeddingService::class);
        $vectorSearch = app(VectorQueryService::class);
        $keywordSearch = app(KeywordSearchService::class);
        $llm = app(LLMService::class);

        // 1. Query embedding
        $queryEmbedding = $embedder->embedQuery($question);

        // 2. Retrieve results
        $vectorResults = collect($vectorSearch->search($queryEmbedding));
        $keywordResults = collect($keywordSearch->search($question));

        // 3. Merge + deduplicate
        $merged = $vectorResults
            ->merge($keywordResults)
            ->unique(fn($r) => $r['payload']['text'] ?? null)
            ->filter(fn($r) => !empty($r['payload']['text']))
            ->sortByDesc('score')
            ->values();

        // Debug scores
        Log::info('Merged Scores:', $merged->pluck('score')->toArray());

        // 4. Filter relevant chunks
        $filtered = $merged
            ->filter(fn($r) => ($r['score'] ?? 0) > 0.2)
            ->take(3)
            ->values();

        // 5. Build context
        $context = $filtered
            ->pluck('payload.text')
            ->implode("\n\n");

        // 6. Safety fallback
        if (empty($context)) {
            return response()->json([
                'answer' => "I couldn't find relevant information.",
                'sources' => []
            ]);
        }

        // 7. Generate answer
        $answer = $llm->answer($question, $context);

        // 8. Format sources (clean output)
        $sources = $filtered->map(function ($r) {
            return [
                'text' => substr($r['payload']['text'], 0, 200),
                'score' => $r['score'] ?? null,
                'document_id' => $r['payload']['document_id'] ?? null
            ];
        });

        return response()->json([
            'answer' => $answer,
            'sources' => $sources
        ]);
    }
}