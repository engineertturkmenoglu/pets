<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use App\Services\GroqAiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiChatController extends Controller
{
    public function chat(Request $request, Pet $pet, GroqAiService $ai): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'history' => ['sometimes', 'array', 'max:20'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,assistant'],
            'history.*.content' => ['required_with:history', 'string', 'max:4000'],
        ]);

        $response = $ai->chat(
            $pet,
            $request->input('message'),
            $request->input('history', []),
        );

        return response()->json([
            'reply' => $response,
        ]);
    }

    public function quickSuggestions(Request $request, Pet $pet): JsonResponse
    {
        abort_if($pet->user_id !== $request->user()->id, 403);

        $species = match ($pet->species) {
            'cat' => 'kedi',
            'bird' => 'kuş',
            'rodent' => 'kemirgen',
            'reptile' => 'sürüngen',
            'fish' => 'balık',
            default => 'köpek',
        };

        $suggestions = [
            "{$pet->name} için ideal günlük beslenme planı ne olmalı?",
            "{$pet->name}'in kilosu normal mi? Değerlendirme yap.",
            "Aşı ve bakım takvimime göre eksiklerim neler?",
            "{$pet->name} için mevsime uygun bakım önerileri ver.",
            "Son sağlık kayıtlarıma bakarak genel bir değerlendirme yap.",
            "{$species} ırkına özel sağlık riskleri neler?",
        ];

        return response()->json(['suggestions' => $suggestions]);
    }
}
