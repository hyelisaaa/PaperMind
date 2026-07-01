<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenRouterService
{
    public function ask($message)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'Content-Type' => 'application/json',
            'HTTP-Referer' => config('app.url'),
            'X-Title' => 'PaperMind',
        ])
            ->connectTimeout(20)
            ->timeout(120)
            ->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'openai/gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are PaperMind, an AI academic writing assistant. Follow the user instructions precisely.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $message,
                    ],
                ],
                'temperature' => 0.4,
                'max_tokens' => 800,
            ]);

        if (!$response->successful()) {
            throw new \Exception($response->body());
        }

        return $response['choices'][0]['message']['content'] ?? '';
    }

    public function askJson($message)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'Content-Type' => 'application/json',
            'HTTP-Referer' => config('app.url'),
            'X-Title' => 'PaperMind',
        ])
            ->connectTimeout(20)
            ->timeout(120)
            ->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'openai/gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a plagiarism detection engine. Always reply with pure JSON only — no markdown, no code fences, no explanation outside JSON.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $message,
                    ],
                ],
                'temperature' => 0.1,
                'max_tokens' => 600,
                'response_format' => ['type' => 'json_object'],
            ]);

        if (!$response->successful()) {
            throw new \Exception($response->body());
        }

        return $response['choices'][0]['message']['content'] ?? '';
    }

    public function grammarAnalyze($message)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'Content-Type' => 'application/json',
            'HTTP-Referer' => config('app.url'),
            'X-Title' => 'PaperMind',
        ])
            ->connectTimeout(20)
            ->timeout(120)
            ->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'openai/gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a grammar and AI-writing detection engine. Always reply with pure JSON only — no markdown, no code fences, no explanation outside JSON.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $message,
                    ],
                ],
                'temperature' => 0.2,
                'max_tokens' => 600,
                'response_format' => ['type' => 'json_object'],
            ]);

        if (!$response->successful()) {
            throw new \Exception($response->body());
        }

        return $response['choices'][0]['message']['content'] ?? '';
    }

    public function detectAI(string $text): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'Content-Type' => 'application/json',
            'HTTP-Referer' => config('app.url'),
            'X-Title' => 'PaperMind',
        ])
            ->connectTimeout(20)
            ->timeout(120)
            ->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'openai/gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a linguistic analysis expert specializing in distinguishing human writing from AI-generated text. Be critical and precise. Always reply with pure JSON only.',
                    ],
                    [
                        'role' => 'user',
                        'content' => "
You are an AI detection system. Carefully analyze the text below for linguistic patterns that distinguish AI-generated text from human writing.

Evaluate these signals critically:
1. Sentence structure variety - humans mix short and long sentences irregularly
2. Transition words - AI overuses 'moreover', 'furthermore', 'in conclusion', 'it is worth noting'
3. Hedging language - AI adds unnecessary qualifiers like 'it is important to', 'one must consider'
4. Vocabulary consistency - AI maintains unnaturally consistent register and formality
5. Repetition of ideas - AI restates the same point in slightly different words
6. Specificity - humans include concrete details, quirks, minor inconsistencies; AI stays generic
7. Punctuation rhythm - AI produces very clean, predictable punctuation patterns
8. Opening and closing patterns - AI opens with restatement and closes with summaries

Be strict: if the text reads smoothly without any personal voice, irregular structure, or concrete specifics, score it high for AI.

Do NOT round to nearest 10. Give precise integer based on actual analysis.

Return ONLY raw JSON, no markdown:
{\"ai_score\": <int 0-100>, \"human_score\": <int 0-100>, \"result\": \"<Likely AI Generated|Possibly AI Generated|Mixed|Likely Human Written>\"}

Text:
{$text}
",
                    ],
                ],
                'temperature' => 0.3,
                'max_tokens' => 200,
                'response_format' => ['type' => 'json_object'],
            ]);

        if (!$response->successful()) {
            throw new \Exception($response->body());
        }

        $raw = $response['choices'][0]['message']['content'] ?? '{}';
        $data = json_decode($raw, true) ?? [];

        return [
            'ai_score' => (int) ($data['ai_score'] ?? 50),
            'human_score' => (int) ($data['human_score'] ?? 50),
            'result' => $data['result'] ?? 'Unknown',
        ];
    }

    public function rewrite($message)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'Content-Type' => 'application/json',
            'HTTP-Referer' => config('app.url'),
            'X-Title' => 'PaperMind',
        ])
            ->connectTimeout(20)
            ->timeout(120)
            ->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'openai/gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are PaperMind. Rewrite the given text to be plagiarism-free while preserving the original meaning. Return ONLY the rewritten text, nothing else.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $message,
                    ],
                ],
                'temperature' => 0.7,
                'max_tokens' => 1000,
            ]);

        if (!$response->successful()) {
            throw new \Exception($response->body());
        }

        return $response['choices'][0]['message']['content'] ?? '';
    }

    public function paraphrase($message)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'Content-Type' => 'application/json',
            'HTTP-Referer' => config('app.url'),
            'X-Title' => 'PaperMind',
        ])
            ->connectTimeout(20)
            ->timeout(120)
            ->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'openai/gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are PaperMind, an expert academic paraphrasing assistant. Rewrite the given text clearly and naturally while preserving the original meaning. Return ONLY the rewritten text - no explanation, no preamble, no quotes.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $message,
                    ],
                ],
                'temperature' => 0.7,
                'max_tokens' => 1000,
            ]);

        if (!$response->successful()) {
            throw new \Exception($response->body());
        }

        return $response['choices'][0]['message']['content'] ?? '';
    }
}