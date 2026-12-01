<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class ClaudeService
{
    public function isConfigured(): bool
    {
        $key = config('petai.ai.api_key');

        return is_string($key) && $key !== '';
    }

    /**
     * @param  array<int, array{role: string, content: mixed}>  $messages
     * @return array{text: string, tokens_input: int, tokens_output: int, model: string}
     */
    public function chat(string $systemPrompt, array $messages): array
    {
        $disclaimer = "\n\n⚠️ Bu bilgi tıbbi tavsiye yerine geçmez. Şüpheli durumlarda mutlaka veterinerinize danışın.";

        if (! $this->isConfigured()) {
            return [
                'text' => 'AI yapılandırması eksik. `.env` içinde PETAI_AI_API_KEY tanımlandığında yanıtlar buradan üretilecek.'.$disclaimer,
                'tokens_input' => 0,
                'tokens_output' => 0,
                'model' => (string) config('petai.ai.model'),
            ];
        }

        if ($messages === []) {
            return [
                'text' => 'İşlenecek mesaj bulunamadı.'.$disclaimer,
                'tokens_input' => 0,
                'tokens_output' => 0,
                'model' => (string) config('petai.ai.model'),
            ];
        }

        $model = config('petai.ai.model');
        $apiKey = config('petai.ai.api_key');

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->timeout(120)->post('https://api.anthropic.com/v1/messages', [
            'model' => $model,
            'max_tokens' => config('petai.ai.max_tokens'),
            'temperature' => config('petai.ai.temperature'),
            'system' => $systemPrompt,
            'messages' => $messages,
        ]);

        if (! $response->successful()) {
            throw new RuntimeException('Anthropic API error: '.$response->body());
        }

        $data = $response->json();
        $text = '';
        foreach ($data['content'] ?? [] as $block) {
            if (($block['type'] ?? '') === 'text') {
                $text .= $block['text'] ?? '';
            }
        }

        if (! str_contains($text, 'tıbbi tavsiye')) {
            $text .= $disclaimer;
        }

        return [
            'text' => $text,
            'tokens_input' => (int) ($data['usage']['input_tokens'] ?? 0),
            'tokens_output' => (int) ($data['usage']['output_tokens'] ?? 0),
            'model' => (string) ($data['model'] ?? $model),
        ];
    }
}
