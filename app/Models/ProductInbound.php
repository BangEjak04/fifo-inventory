<?php

namespace App\Models;

use App\Enums\ProductionSession;
use Database\Factories\ProductInboundFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductInbound extends Model
{
    /** @use HasFactory<ProductInboundFactory> */
    use HasFactory;

    protected $fillable = [
        'product_id',
        'production_date',
        'session',
        'expired_date',
        'quantity_in',
        'quantity_remaining',
        'barcode',
    ];

    protected $casts = [
        'session' => ProductionSession::class,
        'expired_date' => 'date',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
