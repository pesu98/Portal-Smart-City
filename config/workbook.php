<?php

return [
    // Each module can be switched independently; dummy data remains available.
    // Workbook mode exposes published records only; admin preview is separate.
    'sources' => [
        'indicators' => env('INDICATORS_SOURCE', 'dummy'),
        'indicator_details' => env('INDICATOR_DETAILS_SOURCE', 'dummy'),
        'ratings' => env('RATINGS_SOURCE', 'dummy'),
    ],
    'connection' => 'workbook_staging',
    // Owner-confirmed assessment selection, independent of workbook title / DB IDs.
    'assessment' => ['level' => 1, 'year' => 2025, 'numbers' => range(1, 10)],
];
