<?php

return [
    // Options: scip (the SCIP 2030 workbook), dummy (the former sample catalogue), or workbook (legacy workbook catalogue).
    'source' => env('INITIATIVES_CATALOG_SOURCE', 'scip'),
    'data_file' => base_path('config/scip_initiatives.json'),
    'domain_slugs' => [
        'SG' => 'governance', 'SE' => 'economy', 'SP' => 'people', 'SL' => 'living',
        'SM' => 'mobility', 'SEnv' => 'environment', 'SD' => 'infrastructure',
    ],
];
