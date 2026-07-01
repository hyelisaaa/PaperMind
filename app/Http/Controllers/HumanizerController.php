<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Humanize;
use App\Services\OpenRouterService;
use Illuminate\Support\Facades\Auth;

class HumanizerController extends Controller
{
    public function index()
    {
        return view('humanizer.index');
    }

    public function humanize(Request $request)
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

        $prompt = "Tulis ulang teks berikut agar terdengar alami, seperti ditulis oleh manusia, "
            . "hindari pola kalimat khas AI (repetitif, terlalu formal, struktur seragam), "
            . "buat variasi panjang kalimat, gunakan gaya bahasa yang lancar dan tetap akademis, "
            . "tanpa mengubah makna aslinya. "
            . "PENTING: Tulis hasil sebagai teks paragraf biasa saja. "
            . "Jangan gunakan markdown, bullet point, numbering, tanda bintang (*), pagar (#), "
            . "tanda hubung di awal baris (-), emoji, kutip ganda, atau simbol pemformatan apapun. "
            . "Jangan tambahkan judul, catatan, atau penjelasan tambahan. "
            . "Output hanya berupa teks hasil tulisan ulang dalam bentuk paragraf utuh.\n\nText:\n{$textToProcess}";

        try {
            $service = new OpenRouterService();
            $result = $service->ask($prompt);
            $result = $this->cleanResult($result);

            Humanize::create([
                'user_id' => Auth::id(),
                'original_text' => $inputText,
                'humanized_text' => $result,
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
            \Log::error('Humanize failed: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to humanize. Please try again.'], 500);
        }
    }

    /**
     * Bersihkan simbol markdown/formatting dari hasil AI
     * supaya output benar-benar teks polos (tidak terasa "AI banget").
     */
    private function cleanResult(string $text): string
    {
        // Hilangkan heading markdown (#, ##, ###, dst)
        $text = preg_replace('/^#{1,6}\s*/m', '', $text);

        // Hilangkan bold/italic markdown (**text**, *text*, __text__, _text_)
        $text = preg_replace('/(\*\*|__)(.*?)\1/s', '$2', $text);
        $text = preg_replace('/(\*|_)(.*?)\1/s', '$2', $text);

        // Hilangkan bullet point (-, *, •) di awal baris
        $text = preg_replace('/^[\-\*•]\s+/m', '', $text);

        // Hilangkan numbering list (1. 2. dst) di awal baris
        $text = preg_replace('/^\d+[\.\)]\s+/m', '', $text);

        // Hilangkan tanda kutip ganda/pintar yang membungkus seluruh teks
        $text = preg_replace('/^["\'“”‘’]+|["\'“”‘’]+$/u', '', $text);

        // Hilangkan karakter markdown sisa seperti `, ~, >
        $text = str_replace(['`', '~', '>'], '', $text);

        // Rapikan baris kosong berlebih jadi maksimal satu baris kosong
        $text = preg_replace('/\n{3,}/', "\n\n", $text);

        return trim($text);
    }
}