<?php

declare(strict_types=1);

return [
    'form' => [
        'query' => [
            'label' => 'Markttitel',
            'placeholder' => 'Alles durchsuchen ...',
        ],
        'submit' => [
            'label' => 'Suchen',
        ],
    ],
    'hero' => [
        'title' => [
            'title' => 'Märkte suchen',
        ],
        'description' => [
            'description' => 'Entdecken Sie weitere Artikel, Kategorien, Tags oder alles an einem Ort.',
        ],
    ],
    'results' => [
        'markets' => [
            'count' => '{0} Keine Märkte für „:query“|{1} Ein Markt für „:query“|[2,*] :count Märkte für „:query“',
            'closes' => 'Schluss: :date',
            'title' => 'Märkte',
        ],
    ],
];
