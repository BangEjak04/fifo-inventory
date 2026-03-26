<?php

namespace App\Models;

use App\Enums\RequestStatus;
use App\Enums\RequestType;
use Database\Factories\ProductRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductRequest extends Model
{
    /** @use HasFactory<ProductRequestFactory> */
    use HasFactory;

    protected $fillable = [
        'request_number',
        'type',
        'customer_id',
        'user_id',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => RequestStatus::class,
            'type' => RequestType::class,
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProductRequestItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
