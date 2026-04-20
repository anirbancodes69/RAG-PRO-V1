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

    public function stream(Request $request)
    {
        while (ob_get_level() > 0) ob_end_flush();
        ob_implicit_flush(true);

        $question = $request->input('question');

        $embedder = app(\App\Services\EmbeddingService::class);
        $vectorSearch = app(\App\Services\VectorQueryService::class);
        $keywordSearch = app(\App\Services\KeywordSearchService::class);
        $llm = app(\App\Services\LLMService::class);

        $queryEmbedding = $embedder->embedQuery($question);

        $vectorResults = collect($vectorSearch->search($queryEmbedding));
        $keywordResults = collect($keywordSearch->search($question));

        $merged = $vectorResults
            ->merge($keywordResults)
            ->unique(fn($r) => $r['payload']['text'] ?? null)
            ->sortByDesc('score')
            ->values();

        $filtered = $merged
            ->filter(fn($r) => ($r['score'] ?? 0) > 0.2)
            ->take(2);

        $context = $filtered->pluck('payload.text')->implode("\n\n");

        return response()->stream(function () use ($llm, $question, $context) {

            $response = $llm->streamAnswer($question, $context);
            $body = $response->getBody();

            while (!$body->eof()) {
                $chunk = $body->read(1024);

                foreach (explode("\n", $chunk) as $line) {

                    Log::info($chunk);

                    if (!str_starts_with($line, 'data: ')) continue;

                    $data = substr($line, 6);

                    if ($data === '[DONE]') {
                        echo "data: [DONE]\n\n";
                        flush(); // ✅ only flush
                        return;
                    }

                    $json = json_decode($data, true);

                    $content = $json['choices'][0]['delta']['content'] ?? '';

                    if ($content) {
                        echo "data: " . $content . "\n\n";
                        flush(); // ✅ ONLY THIS
                    }
                }
            }
        }, 200, [
            "Content-Type" => "text/event-stream",
            "Cache-Control" => "no-cache",
            "Connection" => "keep-alive",
        ]);
    }
}
