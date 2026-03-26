<?php

declare(strict_types=1);

return [
    'model' => [
        'label' => 'Invoice',
        'pluralLabel' => 'Invoices',
    ],
    'columns' => [
        'request_number' => 'Request number',
        'created_by' => 'Created by',
        'created_at' => 'Created at',
        'updated_at' => 'Updated at',
    ],
    'actions' => [
        'back' => 'Back',
        'print' => 'Print',
    ],
];
