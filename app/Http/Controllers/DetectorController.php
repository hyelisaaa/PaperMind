<?php

namespace App\Http\Controllers;

use App\Models\AIDetection;
use App\Services\OpenRouterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DetectorController extends Controller
{
    protected OpenRouterService $service;

    public function __construct(OpenRouterService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return view('detector.index');
    }

    public function detect(Request $request)
    {
        $request->validate(['text' => 'required|string|min:20|max:5000']);

        try {
            $scores = $this->service->detectAI($request->text);

            AIDetection::create([
                'user_id' => Auth::id(),
                'text' => $request->text,
                'ai_score' => $scores['ai_score'],
                'human_score' => $scores['human_score'],
                'result' => $scores['result'],
            ]);

            return response()->json($scores);

        } catch (\Exception $e) {
            \Log::error('Detector detect failed: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function removeAI(Request $request)
    {
        $request->validate(['text' => 'required|string|min:20|max:5000']);

        $text = trim($request->text);
        $maxAttempts = 3;
        $finalScore = ['ai_score' => 100, 'human_score' => 0, 'result' => 'Possibly AI Generated'];
        $bestText = $text;
        $bestScore = 100;

        try {
            for ($i = 0; $i < $maxAttempts; $i++) {

                $aggressiveness = match ($i) {
                    0 => "Rewrite this text to sound more natural and human. Vary sentence lengths, use simpler transitions.",
                    1 => "Rewrite this text aggressively to remove ALL AI patterns. Add personal voice, use contractions, make sentences uneven and spontaneous.",
                    2 => "This text still sounds AI-generated. Completely restructure it — change sentence order, add casual language, personal observations, and natural imperfections while keeping the core meaning.",
                };

                $rewritten = trim($this->service->rewrite(
                    "{$aggressiveness}\n\nReturn ONLY the rewritten text, nothing else.\n\nText:\n{$text}"
                ));

                if (empty($rewritten))
                    continue;

                $scores = $this->service->detectAI($rewritten);

                if ($scores['ai_score'] < $bestScore) {
                    $bestScore = $scores['ai_score'];
                    $bestText = $rewritten;
                    $finalScore = $scores;
                }

                $text = $rewritten;

                if ($scores['ai_score'] <= 30)
                    break;
            }

            AIDetection::create([
                'user_id' => Auth::id(),
                'text' => $bestText,
                'ai_score' => $finalScore['ai_score'],
                'human_score' => $finalScore['human_score'],
                'result' => $finalScore['result'],
            ]);

            return response()->json([
                'humanized_text' => $bestText,
                'ai_score' => $finalScore['ai_score'],
                'human_score' => $finalScore['human_score'],
            ]);

        } catch (\Exception $e) {
            \Log::error('Detector removeAI failed: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}