<?php

namespace App\Models;

use Database\Factories\ProductOutboundFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductOutbound extends Model
{
    /** @use HasFactory<ProductOutboundFactory> */
    use HasFactory;

    protected $fillable = [
        'product_request_item_id',
        'product_inbound_id',
        'quantity_out',
        'outbound_date',
    ];

    protected function casts(): array
    {
        return [
            'outbound_date' => 'date',
        ];
    }
}
