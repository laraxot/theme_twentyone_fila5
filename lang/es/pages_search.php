<?php

declare(strict_types=1);

return [
    'form' => [
        'query' => [
            'label' => 'Título del mercado',
            'placeholder' => 'Busca lo que quieras ...',
        ],
        'submit' => [
            'label' => 'Buscar',
        ],
    ],
    'hero' => [
        'title' => [
            'title' => 'Buscar mercados',
        ],
        'description' => [
            'description' => 'Descubre más artículos, categorías, etiquetas o todo en un solo lugar.',
        ],
    ],
    'results' => [
        'markets' => [
            'count' => '{0} Ningún mercado para «:query»|{1} Un mercado para «:query»|[2,*] :count mercados para «:query»',
            'closes' => 'Cierre: :date',
            'title' => 'Mercados',
        ],
    ],
];
