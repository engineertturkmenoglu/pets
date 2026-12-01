<?php

/**
 * Standart yavru aşı serileri (doğum tarihine göre hafta).
 * Ülke/klinik farklılıkları olabilir; kullanıcıya "yaklaşık rehber" olarak sunulur.
 */
return [
    'dog' => [
        [
            'key' => 'dog_core_1',
            'label' => 'Karma aşı (ör. DHPPi / 5 birlik) — 1. doz',
            'weeks_from_birth' => 6,
            'keywords' => ['karma', 'dhpp', 'dhppi', '5 birlik', 'nobivac', 'eurican'],
        ],
        [
            'key' => 'dog_core_2',
            'label' => 'Karma aşı — 2. doz',
            'weeks_from_birth' => 9,
            'keywords' => ['karma', 'dhpp', 'dhppi', '5 birlik', 'nobivac', 'eurican'],
        ],
        [
            'key' => 'dog_core_3',
            'label' => 'Karma aşı — 3. doz',
            'weeks_from_birth' => 12,
            'keywords' => ['karma', 'dhpp', 'dhppi', '5 birlik', 'nobivac', 'eurican'],
        ],
        [
            'key' => 'dog_rabies',
            'label' => 'Kuduz aşısı',
            'weeks_from_birth' => 12,
            'keywords' => ['kuduz', 'rabies', 'rabis'],
        ],
        [
            'key' => 'dog_corona',
            'label' => 'Korona virüs aşısı (opsiyonel, klinik önerisine göre)',
            'weeks_from_birth' => 12,
            'keywords' => ['korona', 'corona', 'ccov'],
        ],
    ],

    'cat' => [
        [
            'key' => 'cat_core_1',
            'label' => 'Kedi karma aşısı (ör. FVRCP) — 1. doz',
            'weeks_from_birth' => 8,
            'keywords' => ['karma', 'fvrcp', 'triple', 'nobivac', 'feligen', 'purevax'],
        ],
        [
            'key' => 'cat_core_2',
            'label' => 'Kedi karma aşısı — 2. doz',
            'weeks_from_birth' => 11,
            'keywords' => ['karma', 'fvrcp', 'triple', 'nobivac', 'feligen', 'purevax'],
        ],
        [
            'key' => 'cat_core_3',
            'label' => 'Kedi karma aşısı — 3. doz',
            'weeks_from_birth' => 14,
            'keywords' => ['karma', 'fvrcp', 'triple', 'nobivac', 'feligen', 'purevax'],
        ],
        [
            'key' => 'cat_rabies',
            'label' => 'Kuduz aşısı',
            'weeks_from_birth' => 12,
            'keywords' => ['kuduz', 'rabies', 'rabis'],
        ],
    ],
];
