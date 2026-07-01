<?php

namespace App\Http\Controllers;

use App\Models\AIChat;
use App\Models\GrammarCheck;
use App\Models\Paraphrase;
use App\Models\Humanizer;
use App\Models\AIDetection;
use App\Models\PlagiarismCheck;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $activities = collect();

        // AI Chat
        $activities = $activities->merge(
            AIChat::where('user_id', $userId)
                ->latest()
                ->get()
                ->map(function ($item) {
                    $item->type = 'AI Chat';
                    return $item;
                })
        );

        // Grammar
        $activities = $activities->merge(
            GrammarCheck::where('user_id', $userId)
                ->latest()
                ->get()
                ->map(function ($item) {
                    $item->type = 'Grammar Check';
                    return $item;
                })
        );

        // Paraphrase
        $activities = $activities->merge(
            Paraphrase::where('user_id', $userId)
                ->latest()
                ->get()
                ->map(function ($item) {
                    $item->type = 'Paraphrase';
                    return $item;
                })
        );

        // Humanizer
        $activities = $activities->merge(
            Humanizer::where('user_id', $userId)
                ->latest()
                ->get()
                ->map(function ($item) {
                    $item->type = 'Humanizer';
                    return $item;
                })
        );

        // AI Detector
        $activities = $activities->merge(
            AIDetection::where('user_id', $userId)
                ->latest()
                ->get()
                ->map(function ($item) {
                    $item->type = 'AI Detector';
                    return $item;
                })
        );

        // Plagiarism
        $activities = $activities->merge(
            PlagiarismCheck::where('user_id', $userId)
                ->latest()
                ->get()
                ->map(function ($item) {
                    $item->type = 'Plagiarism';
                    return $item;
                })
        );

        $activities = $activities
            ->sortByDesc('created_at');

        return view('dashboard', [
            'totalChats' => AIChat::where('user_id', $userId)->count(),
            'totalGrammar' => GrammarCheck::where('user_id', $userId)->count(),
            'totalParaphrase' => Paraphrase::where('user_id', $userId)->count(),
            'totalHumanizer' => Humanizer::where('user_id', $userId)->count(),
            'totalDetection' => AIDetection::where('user_id', $userId)->count(),
            'totalPlagiarism' => PlagiarismCheck::where('user_id', $userId)->count(),
            'userName' => Auth::user()->name,
            'activities' => $activities,
        ]);
    }
}