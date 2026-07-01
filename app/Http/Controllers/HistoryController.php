<?php

namespace App\Http\Controllers;

use App\Models\AIChat;
use App\Models\GrammarCheck;
use App\Models\Paraphrase;
use App\Models\Humanizer;
use App\Models\AIDetection;
use App\Models\PlagiarismCheck;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index($type)
    {
        $userId = Auth::id();

        switch ($type) {

            case 'plagiarism':
                $data = PlagiarismCheck::where('user_id', $userId)
                    ->latest()
                    ->get();
                $title = 'Plagiarism History';
                break;

            case 'paraphrase':
                $data = Paraphrase::where('user_id', $userId)
                    ->latest()
                    ->get();
                $title = 'Paraphrase History';
                break;

            case 'detector':
                $data = AIDetection::where('user_id', $userId)
                    ->latest()
                    ->get();
                $title = 'AI Detector History';
                break;

            case 'grammar':
                $data = GrammarCheck::where('user_id', $userId)
                    ->latest()
                    ->get();
                $title = 'Grammar History';
                break;

            case 'humanizer':
                $data = Humanizer::where('user_id', $userId)
                    ->latest()
                    ->get();
                $title = 'Humanizer History';
                break;

            case 'chat':
                $data = AIChat::where('user_id', $userId)
                    ->latest()
                    ->get();
                $title = 'AI Chat History';
                break;

            default:
                abort(404);
        }

        return view('history.index', compact(
            'data',
            'title',
            'type'
        ));
    }
}