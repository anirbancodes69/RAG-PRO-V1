<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class LLMService
{
    public function answer(string $question, string $context)
    {
        $prompt = "
You are an AI assistant answering questions from company documents.

RULES:
- Use ONLY the provided context
- If answer is not clearly present → say 'I don't know'
- Do NOT guess or infer

ANSWER STYLE:
- Extract exact facts from the context
- Be concise and precise
- If multiple points exist, use bullet points
- Do not include unrelated information

CONTEXT:
----------------
$context
----------------

QUESTION:
$question

ANSWER:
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