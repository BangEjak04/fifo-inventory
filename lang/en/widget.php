<?php

declare(strict_types=1);

return [
    'overview' => [
        'stock' => [
            'label' => '',
            'description' => '',
        ],
    ],
    'stock' => [
        'label' => 'Stock Table',
        'columns' => [
            'product' => [
                'name' => 'Product Name',
                'type' => 'Product Type',
                'quantity_remaining' => 'Quantity Remaining',
            ],
        ],
    ],
];
