<?php

return [
    'ai' => [
        'provider' => env('PETAI_AI_PROVIDER', 'anthropic'),
        'api_key' => env('PETAI_AI_API_KEY'),
        'model' => env('PETAI_AI_MODEL', 'claude-sonnet-4-5'),
        'max_tokens' => (int) env('PETAI_AI_MAX_TOKENS', 1024),
        'temperature' => (float) env('PETAI_AI_TEMPERATURE', 0.3),
        'history_max_messages' => (int) env('PETAI_AI_HISTORY_MAX_MESSAGES', 24),
        'max_image_bytes' => (int) env('PETAI_AI_MAX_IMAGE_BYTES', 5_242_880),
    ],

    'limits' => [
        'free_tier_monthly_ai_messages' => (int) env('PETAI_FREE_MONTHLY_AI_MESSAGES', 5),
    ],

    'safety' => [
        'emergency_keywords' => [
            'kan', 'kanama', 'nefes', 'nefes darlığı', 'bayıl', 'bilinç', 'zehir', 'zehirlen',
            'köpük', 'havale', 'kramp', 'şok', 'acil', 'boğul', 'boğuluyor',
        ],
    ],
];
