<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'TYPO3Training',
    'description' => 'Exercise for creating a site package extension.',
    'category' => 'templates',
    'author' => 'Niklas Kanthak',
    'author_email' => 'niklas.kanthak@online.de',
    'state' => 'stable',
    'clearCacheOnLoad' => 0,
    'version' => '1.0.6',
    'constraints' => [
        'depends' => [
            'typo3' => '13.0.0-14.9.99',
            'news' => '12.0.0-14.9.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
