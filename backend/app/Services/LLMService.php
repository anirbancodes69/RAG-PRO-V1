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

    public function streamAnswer($question, $context)
    {
        $prompt = "
You are an AI assistant answering questions from company documents.

Rules:
- Answer ONLY using the provided context
- Do NOT add any external knowledge
- Do NOT rephrase or rewrite sentences
- Extract exact relevant lines from the context

Formatting rules:
- If multiple points exist, return them as bullet points
- Keep sentences exactly as they appear (fix only minor spacing if needed)
- Do NOT combine unrelated sentences

If the answer is not found, say: 'I don't know'

Context:
----------------
$context
----------------

Question:
$question

Answer:
";

        $client = new \GuzzleHttp\Client();

        return $client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . config('services.openai.key'),
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'model' => 'gpt-4o',
                'stream' => true,
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ]
            ],
            'stream' => true,
        ]);
    }
}