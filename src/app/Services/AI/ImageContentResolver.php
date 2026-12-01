<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageContentResolver
{
    /**
     * Anthropic image block veya null (çözülemezse metin yanıtına ek not).
     */
    public function resolveToAnthropicBlock(?string $imageUrl): array
    {
        if ($imageUrl === null || $imageUrl === '') {
            return ['block' => null, 'fallback_note' => ''];
        }

        $maxBytes = (int) config('petai.ai.max_image_bytes', 5_242_880);

        if (Str::startsWith($imageUrl, ['http://', 'https://'])) {
            $response = Http::timeout(15)
                ->withOptions(['allow_redirects' => true])
                ->get($imageUrl);

            if (! $response->successful()) {
                return [
                    'block' => null,
                    'fallback_note' => ' Görsel URL’sine erişilemedi; sadece metinle yanıt ver.',
                ];
            }

            $body = $response->body();
            if (strlen($body) > $maxBytes) {
                return [
                    'block' => null,
                    'fallback_note' => ' Görsel çok büyük; sadece metinle yanıt ver.',
                ];
            }

            $mediaType = $this->normalizeMediaType($response->header('Content-Type'), $imageUrl);

            return [
                'block' => [
                    'type' => 'image',
                    'source' => [
                        'type' => 'base64',
                        'media_type' => $mediaType,
                        'data' => base64_encode($body),
                    ],
                ],
                'fallback_note' => '',
            ];
        }

        $path = ltrim(parse_url($imageUrl, PHP_URL_PATH) ?? '', '/');
        if (Str::startsWith($path, 'storage/')) {
            $path = Str::after($path, 'storage/');
        }

        if ($path !== '' && Storage::disk('public')->exists($path)) {
            $bytes = Storage::disk('public')->get($path);
            if (strlen($bytes) > $maxBytes) {
                return [
                    'block' => null,
                    'fallback_note' => ' Yerel görsel çok büyük; sadece metinle yanıt ver.',
                ];
            }
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $mediaType = match ($ext) {
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                default => 'image/jpeg',
            };

            return [
                'block' => [
                    'type' => 'image',
                    'source' => [
                        'type' => 'base64',
                        'media_type' => $mediaType,
                        'data' => base64_encode($bytes),
                    ],
                ],
                'fallback_note' => '',
            ];
        }

        return [
            'block' => null,
            'fallback_note' => ' Görsel okunamadı; sadece metinle yanıt ver.',
        ];
    }

    private function normalizeMediaType(?string $header, string $url): string
    {
        $h = $header ? strtolower(trim(explode(';', $header)[0])) : '';
        if (in_array($h, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) {
            return $h;
        }

        $ext = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));

        return match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };
    }
}
