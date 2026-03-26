<?php

namespace Database\Seeders;

use App\Enums\ProductType;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::factory()->create([
            'name' => 'Ayam Potong',
            'code' => 'AYAM',
            'type' => ProductType::DRY,
            'min_stock' => 10,
        ]);
    }
}
