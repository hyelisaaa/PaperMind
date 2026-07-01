<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paraphrase;
use App\Services\OpenRouterService;
use Illuminate\Support\Facades\Auth;

class ParaphraseController extends Controller
{
    public function index()
    {
        return view('paraphrase.index');
    }

    public function paraphrase(Request $request)
    {
        $request->validate(['text' => 'required|string|min:5']);

        $role = strtolower(Auth::user()?->role ?? 'free');
        $inputText = trim($request->text);
        $wordCount = str_word_count($inputText);
        $overLimit = ($role === 'free' && $wordCount > 125);

        // Free user: potong teks ke 125 kata sebelum dikirim ke AI
        $textToProcess = $inputText;
        if ($overLimit) {
            $words = explode(' ', $inputText);
            $textToProcess = implode(' ', array_slice($words, 0, 125));
        }

        $mode = $request->mode ?? 'standard';

        $modeInstruction = match ($mode) {
            'formal' => 'Use formal and professional academic language.',
            'simple' => 'Use simple, easy-to-understand language suitable for general readers.',
            'creative' => 'Use creative and engaging language with varied sentence structures.',
            default => 'Use clear and natural language while maintaining the original tone.',
        };

        $prompt = "Paraphrase the following text. {$modeInstruction}\n\nText:\n{$textToProcess}";

        try {
            $service = new OpenRouterService();
            $result = $service->paraphrase($prompt);

            Paraphrase::create([
                'user_id' => Auth::id(),
                'original_text' => $inputText,
                'paraphrased_text' => $result,
                'mode' => $mode,
            ]);

            return response()->json([
                'success' => true,
                'result' => $result,
                'role' => $role,
                'word_count' => $wordCount,
                'limit' => 125,
                'over_limit' => $overLimit,
            ]);

        } catch (\Exception $e) {
            \Log::error('Paraphrase failed: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to paraphrase. Please try again.'], 500);
        }
    }
}