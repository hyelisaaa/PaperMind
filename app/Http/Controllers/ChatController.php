<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OpenRouterService;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat.index');
    }

    public function send(Request $request)
    {
        try {

            $request->validate([
                'message' => 'required'
            ]);

            set_time_limit(120);

            $service = new OpenRouterService();

            $reply = $service->ask(
                $request->message
            );

            return response()->json([
                'success' => true,
                'reply' => $reply
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'reply' => 'AI sedang sibuk atau timeout. Silakan coba lagi.'
            ]);
        }
    }
}