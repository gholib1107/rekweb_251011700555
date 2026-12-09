<?php
namespace Database\Seeders;
use App\Models\Product;
use Illuminate\Database\Seeder;
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        if (! Product::query()->exists()) Product::factory()->count(10)->create();
    }
}
