<?php

declare(strict_types=1);

return [
    'form' => [
        'query' => [
            'label' => 'Titolo del mercato',
            'placeholder' => 'Cerca qualsiasi cosa ...',
        ],
        'submit' => [
            'label' => 'Cerca',
        ],
    ],
    'hero' => [
        'title' => [
            'title' => 'Cerca mercati',
        ],
        'description' => [
            'description' => 'Scopri altri articoli, categorie, tag o tutto in un unico posto.',
        ],
    ],
    'results' => [
        'markets' => [
            'count' => '{0} Nessun mercato per «:query»|{1} Un mercato per «:query»|[2,*] :count mercati per «:query»',
            'closes' => 'Chiusura il :date',
            'title' => 'Mercati',
        ],
    ],
];
