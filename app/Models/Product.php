<?php

namespace App\Models;

use App\Enums\ProductType;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = ['name', 'code', 'type', 'min_stock', 'is_active'];

    protected function casts(): array
    {
        return [
            'type' => ProductType::class,
        ];
    }

    public function inbounds(): HasMany
    {
        return $this->hasMany(ProductInbound::class);
    }
}
