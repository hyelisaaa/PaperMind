<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OpenRouterService;

class PlagiarismController extends Controller
{
    protected OpenRouterService $ai;

    public function __construct(OpenRouterService $ai)
    {
        $this->ai = $ai;
    }

    public function run(Request $request)
    {
        $request->validate(['text' => 'required|string|min:20']);

        $text = mb_substr(trim($request->text), 0, 1500);

        // Pecah jadi kalimat
        $sentences = array_values(array_filter(
            preg_split('/(?<=[.!?])\s+/', $text),
            fn($s) => mb_strlen(trim($s)) > 10
        ));

        $totalSentences = count($sentences);

        if ($totalSentences === 0) {
            return response()->json([
                'score' => 0,
                'minor_change' => 0,
                'identical' => 0,
                'result' => 'Text too short to analyze.',
            ]);
        }

        $sentenceList = implode("\n", array_map(
            fn($i, $s) => ($i + 1) . '. ' . trim($s),
            array_keys($sentences),
            $sentences
        ));

        $prompt = <<<PROMPT
You are a plagiarism detection engine. I will give you a numbered list of sentences.

For each sentence, classify it as:
- "identical"    → the sentence (or very close wording) is commonly found verbatim in textbooks, Wikipedia, news articles, or well-known publications
- "paraphrased"  → the idea/structure is clearly derived from a known source, but words are changed
- "original"     → the sentence appears to be the author's own writing, not from a known source

Be strict and realistic:
- Academic definitions, well-known facts stated in textbook language → likely "identical"
- Reworded versions of common explanations → likely "paraphrased"  
- Personal opinions, unique phrasing, specific details → "original"

Sentences to classify:
{$sentenceList}

Respond ONLY with a JSON object like this (no markdown, no explanation):
{
  "classifications": ["identical", "original", "paraphrased", ...],
  "result": "2 sentence summary of findings in the same language as the input text"
}

The "classifications" array must have exactly {$totalSentences} items, one per sentence.
PROMPT;

        try {
            $raw = $this->ai->ask($prompt);
            $data = $this->parseJson($raw);

            $classifications = $data['classifications'] ?? [];

            // Hitung dari klasifikasi nyata
            $identicalCount = count(array_filter($classifications, fn($c) => strtolower($c) === 'identical'));
            $paraphrasedCount = count(array_filter($classifications, fn($c) => strtolower($c) === 'paraphrased'));

            $identicalPct = (int) round(($identicalCount / $totalSentences) * 100);
            $paraphrasedPct = (int) round(($paraphrasedCount / $totalSentences) * 100);
            $score = (int) round($identicalPct * 0.7 + $paraphrasedPct * 0.3);

            return response()->json([
                'score' => min(100, $score),
                'minor_change' => min(100, $paraphrasedPct),
                'identical' => min(100, $identicalPct),
                'result' => $data['result'] ?? 'Analysis complete.',
            ]);

        } catch (\Exception $e) {
            \Log::error('Plagiarism run failed: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fix(Request $request)
    {
        $request->validate(['text' => 'required|string|min:20']);

        $text = mb_substr(trim($request->text), 0, 1500);

        try {
            // 1. Rewrite dulu
            $fixedText = trim($this->ai->rewrite("Rewrite this text to be plagiarism-free while preserving the original meaning:\n\n{$text}"));

            // 2. Analisis teks hasil rewrite (sama persis dengan logika run())
            $sentences = array_values(array_filter(
                preg_split('/(?<=[.!?])\s+/', $fixedText),
                fn($s) => mb_strlen(trim($s)) > 10
            ));

            $totalSentences = count($sentences);

            if ($totalSentences === 0) {
                return response()->json([
                    'fixed_text' => $fixedText,
                    'score' => 0,
                    'minor_change' => 0,
                    'identical' => 0,
                    'result' => 'Rewrite complete.',
                ]);
            }

            $sentenceList = implode("\n", array_map(
                fn($i, $s) => ($i + 1) . '. ' . trim($s),
                array_keys($sentences),
                $sentences
            ));

            $prompt = <<<PROMPT
You are a plagiarism detection engine. I will give you a numbered list of sentences.

For each sentence, classify it as:
- "identical"    → the sentence (or very close wording) is commonly found verbatim in textbooks, Wikipedia, news articles, or well-known publications
- "paraphrased"  → the idea/structure is clearly derived from a known source, but words are changed
- "original"     → the sentence appears to be the author's own writing, not from a known source

Be strict and realistic:
- Academic definitions, well-known facts stated in textbook language → likely "identical"
- Reworded versions of common explanations → likely "paraphrased"
- Personal opinions, unique phrasing, specific details → "original"

Sentences to classify:
{$sentenceList}

Respond ONLY with a JSON object like this (no markdown, no explanation):
{
  "classifications": ["identical", "original", "paraphrased", ...],
  "result": "2 sentence summary of findings in the same language as the input text"
}

The "classifications" array must have exactly {$totalSentences} items, one per sentence.
PROMPT;

            $raw = $this->ai->ask($prompt);
            $data = $this->parseJson($raw);

            $classifications = $data['classifications'] ?? [];
            $identicalCount = count(array_filter($classifications, fn($c) => strtolower($c) === 'identical'));
            $paraphrasedCount = count(array_filter($classifications, fn($c) => strtolower($c) === 'paraphrased'));

            $identicalPct = (int) round(($identicalCount / $totalSentences) * 100);
            $paraphrasedPct = (int) round(($paraphrasedCount / $totalSentences) * 100);
            $score = (int) round($identicalPct * 0.7 + $paraphrasedPct * 0.3);

            return response()->json([
                'fixed_text' => $fixedText,
                'score' => min(100, $score),
                'minor_change' => min(100, $paraphrasedPct),
                'identical' => min(100, $identicalPct),
                'result' => $data['result'] ?? 'Rewrite complete.',
            ]);

        } catch (\Exception $e) {
            \Log::error('Plagiarism fix failed: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    // ── helpers ──────────────────────────────────────────────────────────

    private function parseJson(string $raw): array
    {
        // Hapus markdown fences jika AI nekat menambahkannya
        $clean = preg_replace('/```json|```/i', '', $raw);
        $clean = trim($clean);

        // Ambil objek JSON pertama yang ditemukan
        if (preg_match('/\{.*\}/s', $clean, $matches)) {
            $decoded = json_decode($matches[0], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        throw new \Exception('Invalid JSON from AI: ' . $raw);
    }

    private function clamp(mixed $value, int $min = 0, int $max = 100): int
    {
        return max($min, min($max, (int) $value));
    }

    public function index()
    {
        return view('plagiarism.index'); // sesuaikan nama view-nya
    }
}