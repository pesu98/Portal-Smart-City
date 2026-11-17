<?php

return [
    // Each module can be switched independently; dummy data remains available.
    // Workbook mode exposes published records only; admin preview is separate.
    'sources' => [
        'indicators' => env('INDICATORS_SOURCE', 'dummy'),
        'indicator_details' => env('INDICATOR_DETAILS_SOURCE', 'dummy'),
        'ratings' => env('RATINGS_SOURCE', 'dummy'),
        'initiatives' => env('INITIATIVES_SOURCE', 'dummy'),
    ],
    'connection' => 'workbook_staging',
    // Owner-confirmed assessment selection, independent of workbook title / DB IDs.
    'assessment' => ['level' => 1, 'year' => 2025, 'numbers' => range(1, 10)],
    // Portal owner confirmed Level 1 indicators 1–10 achieved on 2026-11-17.
    // Separate from measurement verification and publication; does not release held data.
    // Explicit level/year/number scope prevents applying this to future assessments.
    'indicator_achievement_statuses' => [
        1 => [2025 => [
            1 => 'achieved', 2 => 'achieved', 3 => 'achieved', 4 => 'achieved',
            5 => 'achieved', 6 => 'achieved', 7 => 'achieved', 8 => 'achieved',
            9 => 'achieved', 10 => 'achieved',
        ]],
    ],
    // Owner-confirmed operating status only, independent of calculation role/publication.
    // Shape: [level => [evaluation_year => [canonical_source_id => 'active'|'inactive']]].
    // Missing or unsupported values display "Status not confirmed". Do not infer from URLs.
    // Owner requested Active for all 46 current canonical systems on 2026-11-13.
    // Explicit IDs keep future imports from being marked active automatically.
    'initiative_operating_statuses' => [
        1 => [2025 => [
            '1.2' => 'active', '1.3' => 'active', '1.4' => 'active', '1.5' => 'active',
            '1.6' => 'active', '1.7' => 'active', '1.10' => 'active', '1.11' => 'active',
            '1.12' => 'active', '1.13' => 'active', '1.16' => 'active', '1.17' => 'active',
            '1.18' => 'active', '2.1' => 'active', '2.2' => 'active', '2.3' => 'active',
            '2.4' => 'active', '3.1' => 'active', '3.2' => 'active', '3.3' => 'active',
            '3.4' => 'active', '3.5' => 'active', '3.6' => 'active', '3.7' => 'active',
            '3.8' => 'active', '3.9' => 'active', '3.10' => 'active', '4.1' => 'active',
            '4.2' => 'active', '5.1' => 'active', '5.2' => 'active', '5.3' => 'active',
            '5.4' => 'active', '6.1' => 'active', '6.2' => 'active', '6.3' => 'active',
            '7.1' => 'active', '7.2' => 'active', '8.1' => 'active', '8.2' => 'active',
            '8.3' => 'active', '9.1' => 'active', '9.2' => 'active', '9.3' => 'active',
            '10.1' => 'active', '10.2' => 'active',
        ]],
    ],
    // Owner approved publishing the measurement while this specific link stays private.
    // This does not resolve the mapping or waive any High-priority issue.
    'withheld_association_exceptions' => [
        ['level' => 1, 'year' => 2025, 'number' => 1, 'source_id' => '1.1'],
    ],
];
