<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::factory()->count(10)->create();
    }
}

// \App\Models\Product::count();

// $product = \App\Models\Product::find(11);
// $product->delete();