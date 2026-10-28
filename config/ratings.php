<?php

// Editorial content, not a live assessment feed. Replace sample data when confirmed.
return [
    'levels' => [
        1 => ['title' => 'Smart City Early Adopter', 'short_title' => 'Early Adopter', 'status' => 'Achieved', 'description' => 'The first level recognises the foundations of a smart city: a master plan, a dedicated unit, an initial dashboard and baseline indicator compliance.', 'sample' => true],
        2 => ['title' => 'Developing Smart City', 'short_title' => 'Developing Smart City', 'status' => 'Details forthcoming', 'description' => 'Explore the next stage in the Smart City Rating Programme. Assessment criteria, evidence requirements and indicator details will be added once confirmed.', 'sample' => false],
        3 => ['title' => 'Leading Smart City', 'short_title' => 'Leading Smart City', 'status' => 'Details forthcoming', 'description' => 'Assessment criteria, evidence requirements and indicator details for this level will be added once confirmed.', 'sample' => false],
        4 => ['title' => 'Visionary Smart City', 'short_title' => 'Visionary Smart City', 'status' => 'Details forthcoming', 'description' => 'Assessment criteria, evidence requirements and indicator details for this level will be added once confirmed.', 'sample' => false],
    ],
    'assessments' => [
        1 => [
            'criteria' => [
                ['id' => 'K1', 'title' => 'Smart City Master Plan Development', 'weight' => 20, 'progress' => 100, 'target' => 'Smart city master plan developed and in place.', 'evidence' => [
                    ['title' => 'Approved master plan document', 'submitted' => true],
                    ['title' => 'Approval or endorsement record', 'submitted' => true],
                    ['title' => 'Stakeholder consultation record', 'submitted' => true],
                ]],
                ['id' => 'K2', 'title' => 'Smart City Unit or Committee', 'weight' => 10, 'progress' => 100, 'target' => 'A smart city unit or committee established and operating.', 'evidence' => [
                    ['title' => 'Establishment letter or terms of reference', 'submitted' => true],
                    ['title' => 'List of members and roles', 'submitted' => true],
                ]],
                ['id' => 'K3', 'title' => 'Initial Dashboard or Mini Command Centre', 'weight' => 20, 'progress' => 100, 'target' => 'An initial dashboard or mini command centre in operation.', 'evidence' => [
                    ['title' => 'Screenshots or site evidence', 'submitted' => true],
                    ['title' => 'List of data sources', 'submitted' => true],
                    ['title' => 'Description of how it is used', 'submitted' => true],
                ]],
                ['id' => 'K4', 'title' => 'Compliance with MS ISO 37122:2019 Indicators', 'weight' => 50, 'progress' => 75, 'target' => 'All required indicators validated with supporting evidence.', 'indicator_criterion' => true, 'evidence' => [
                    ['title' => 'Indicator data sheets', 'submitted' => true],
                    ['title' => 'Methodology notes', 'submitted' => true],
                    ['title' => 'Validation record', 'submitted' => false],
                ]],
            ],
            'indicators' => [
                ['id' => 'IND-01', 'title' => 'City Services Requested Online', 'domain' => 'governance', 'status' => 'Achieved'],
                ['id' => 'IND-02', 'title' => 'Construction Permits Through e-Submission', 'domain' => 'governance', 'status' => 'Achieved'],
                ['id' => 'IND-03', 'title' => 'E-Payment to the City', 'domain' => 'economy', 'status' => 'In Progress'],
                ['id' => 'IND-04', 'title' => null, 'domain' => 'living', 'status' => 'Achieved'],
                ['id' => 'IND-05', 'title' => null, 'domain' => 'people', 'status' => 'Achieved'],
                ['id' => 'IND-06', 'title' => null, 'domain' => 'mobility', 'status' => 'Achieved'],
                ['id' => 'IND-07', 'title' => null, 'domain' => 'environment', 'status' => 'Achieved'],
                ['id' => 'IND-08', 'title' => null, 'domain' => 'infrastructure', 'status' => 'Achieved'],
                ['id' => 'IND-09', 'title' => null, 'domain' => 'governance', 'status' => 'Achieved'],
                ['id' => 'IND-10', 'title' => null, 'domain' => 'economy', 'status' => 'Achieved'],
                ['id' => 'IND-11', 'title' => null, 'domain' => 'living', 'status' => 'In Progress'],
                ['id' => 'IND-12', 'title' => null, 'domain' => 'people', 'status' => 'Pending'],
            ],
        ],
    ],
];
