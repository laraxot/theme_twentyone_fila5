<?php

declare(strict_types=1);

return [
    'form' => [
        'query' => [
            'label' => 'Market title',
            'placeholder' => 'Search anything ...',
        ],
        'submit' => [
            'label' => 'Search',
        ],
    ],
    'hero' => [
        'title' => [
            'title' => 'Search markets',
        ],
        'description' => [
            'description' => 'Find out more articles, categories, tags, or everything in one place.',
        ],
    ],
    'results' => [
        'markets' => [
            'count' => '{0} No markets for “:query”|{1} One market for “:query”|[2,*] :count markets for “:query”',
            'closes' => 'Closing date: :date',
            'title' => 'Markets',
        ],
    ],
];
