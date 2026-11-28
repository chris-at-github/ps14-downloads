<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Ps14 Downloads',
    'description' => 'Extends the TYPO3 core element file links (uploads) with a download list.',
    'category' => 'fe',
    'author' => 'Christian Pschorr',
    'author_email' => 'pschorr.christian@gmail.com',
    'author_company' => '',
    'state' => 'alpha',
    'version' => '14.1.0',
    'constraints' => [
        'depends' => [
            'typo3' => '14.0.0-14.99.99',
            'fluid_styled_content' => '14.0.0-14.99.99',
            'ps14_foundation' => '14.0.0-14.99.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
