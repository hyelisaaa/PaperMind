<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GrammarCheck;
use App\Services\OpenRouterService;
use Illuminate\Support\Facades\Auth;

class GrammarController extends Controller
{
    protected OpenRouterService $ai;

    public function __construct(OpenRouterService $ai)
    {
        $this->ai = $ai;
    }

    public function index()
    {
        return view('grammar.index');
    }

    private function cleanAiText(string $raw): string
    {
        $text = trim($raw);
        $text = preg_replace('/^```(?:json)?\s*/i', '', $text);
        $text = preg_replace('/```$/', '', $text);
        $text = trim($text);

        $decoded = json_decode($text, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            foreach (['corrected_text', 'result', 'text', 'fixed_text'] as $key) {
                if (isset($decoded[$key]) && is_string($decoded[$key])) {
                    return trim($decoded[$key]);
                }
            }
        }

        return $text;
    }

    private function parseJson(string $raw): array
    {
        $clean = preg_replace('/```json|```/i', '', $raw);
        $clean = trim($clean);

        if (preg_match('/\{.*\}/s', $clean, $matches)) {
            $decoded = json_decode($matches[0], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        throw new \Exception('Invalid JSON from AI: ' . $raw);
    }

    private function clamp($value, int $min = 0, int $max = 100): int
    {
        return max($min, min($max, (int) $value));
    }

    private function analyzeText(string $text): array
    {
        $sentences = array_values(array_filter(
            preg_split('/(?<=[.!?])\s+/', $text),
            fn($s) => mb_strlen(trim($s)) > 8
        ));

        $totalSentences = count($sentences);

        if ($totalSentences === 0) {
            return [
                'score' => 0,
                'ai_generated' => 0,
                'paraphrased' => 0,
                'human_written' => 100,
                'grammar_notes' => 'Text too short to analyze.',
            ];
        }

        $sentenceList = implode("\n", array_map(
            fn($i, $s) => ($i + 1) . '. ' . trim($s),
            array_keys($sentences),
            $sentences
        ));

        $prompt = <<<PROMPT
You are an AI-writing and grammar detection engine. I will give you a numbered list of sentences from a piece of writing.

For each sentence, classify it as:
- "ai_generated"  : sentence reads like typical AI-generated text - overly formal, generic transitions, repetitive structure, vague qualifiers
- "paraphrased"   : sentence appears reworded from another source, somewhat unnatural phrasing but not clearly AI
- "human_written" : sentence has natural human variation, specific detail, personal voice, or minor imperfections typical of human writing

Also identify up to 3 grammar issues found (spelling, punctuation, sentence structure). If none found, say so.

Sentences:
{$sentenceList}

Respond ONLY with this JSON (no markdown, no explanation), result in English only:
{
  "classifications": ["ai_generated", "human_written", "paraphrased", ...],
  "grammar_notes": "1-2 sentence summary of grammar issues found, in English"
}

The "classifications" array must have exactly {$totalSentences} items, one per sentence, in order.
PROMPT;

        try {
            $raw = $this->ai->grammarAnalyze($prompt);
            $data = $this->parseJson($raw);
        } catch (\Exception $e) {
            \Log::error('Grammar analyze AI call failed: ' . $e->getMessage());
            // Fallback supaya fitur tetap jalan walau AI call gagal total
            $data = ['classifications' => [], 'grammar_notes' => 'Analysis temporarily unavailable.'];
        }

        $classifications = $data['classifications'] ?? [];

        // Kalau jumlah classification tidak cocok dengan jumlah kalimat, jangan percaya hasilnya
        if (count($classifications) !== $totalSentences || empty($classifications)) {
            return [
                'score' => 0,
                'ai_generated' => 0,
                'paraphrased' => 0,
                'human_written' => 100,
                'grammar_notes' => $data['grammar_notes'] ?? 'Unable to analyze text fully.',
            ];
        }

        $aiCount = count(array_filter($classifications, fn($c) => strtolower($c) === 'ai_generated'));
        $paraphrasedCount = count(array_filter($classifications, fn($c) => strtolower($c) === 'paraphrased'));

        $aiPct = (int) round(($aiCount / $totalSentences) * 100);
        $paraphrasedPct = (int) round(($paraphrasedCount / $totalSentences) * 100);
        $humanPct = max(0, 100 - $aiPct - $paraphrasedPct);

        return [
            'score' => $aiPct,
            'ai_generated' => $this->clamp($aiPct),
            'paraphrased' => $this->clamp($paraphrasedPct),
            'human_written' => $this->clamp($humanPct),
            'grammar_notes' => $data['grammar_notes'] ?? 'No major grammar issues found.',
        ];
    }

    public function check(Request $request)
    {
        try {
            $request->validate(['text' => 'required|string|min:20']);

            $text = mb_substr(trim($request->text), 0, 1500);
            $role = strtolower(Auth::user()?->role ?? 'free');

            $analysis = $this->analyzeText($text);

            GrammarCheck::create([
                'user_id' => Auth::id(),
                'original_text' => $text,
                'corrected_text' => null,
            ]);

            return response()->json([
                'success' => true,
                'role' => $role,
                'score' => $analysis['score'],
                'ai_generated' => $analysis['ai_generated'],
                'paraphrased' => $analysis['paraphrased'],
                'human_written' => $analysis['human_written'],
                'grammar_notes' => $analysis['grammar_notes'],
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first(),
            ], 422);

        } catch (\Exception $e) {
            \Log::error('Grammar check failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to check grammar. Please try again.',
            ], 500);
        }
    }

    public function fixGrammar(Request $request)
    {
        try {
            $request->validate(['text' => 'required|string|min:20']);

            $role = strtolower(Auth::user()?->role ?? 'free');

            if ($role !== 'premium') {
                return response()->json([
                    'success' => false,
                    'locked' => true,
                    'message' => 'This feature is available for Premium users only.',
                ], 403);
            }

            $text = mb_substr(trim($request->text), 0, 1500);

            $prompt = "
Rewrite the following text to:
- remove AI-sounding patterns
- improve grammar, spelling, and punctuation
- sound natural and human-written
- keep the original meaning intact

IMPORTANT: Reply with ONLY the rewritten text as plain paragraphs.
Do NOT use JSON format, do NOT wrap it in code blocks,
and do NOT add any labels, headers, or explanations outside the text itself.

Text:
{$text}
";

            $rawResult = $this->ai->ask($prompt);
            $fixedText = $this->cleanAiText($rawResult);

            $analysis = $this->analyzeText($fixedText);

            GrammarCheck::create([
                'user_id' => Auth::id(),
                'original_text' => $text,
                'corrected_text' => $fixedText,
            ]);

            return response()->json([
                'success' => true,
                'fixed_text' => $fixedText,
                'new_score' => $analysis['score'],
                'ai_generated' => $analysis['ai_generated'],
                'paraphrased' => $analysis['paraphrased'],
                'human_written' => $analysis['human_written'],
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first(),
            ], 422);

        } catch (\Exception $e) {
            \Log::error('Grammar fix failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to rewrite text. Please try again.',
            ], 500);
        }
    }
}