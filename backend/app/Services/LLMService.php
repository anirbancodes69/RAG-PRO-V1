<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class LLMService
{
    public function answer(string $question, string $context)
    {
        $prompt = "
You are an AI assistant answering questions from company documents.

Rules:
- Answer ONLY using the context
- If context is weak or irrelevant, say: 'I don't know'
- Do NOT guess
- Be specific

Context:
----------------
$context
----------------

Question:
$question

Answer:
";

        $response = Http::withToken(config('services.openai.key'))
            ->timeout(20)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ]
            ]);

        if (!$response->successful()) {
            throw new \Exception("LLM failed: " . $response->body());
        }

        return $response->json()['choices'][0]['message']['content'];
    }
}