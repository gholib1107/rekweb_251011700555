<?php
namespace Database\Factories;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => fake()->unique()->words(3, true), 'description' => fake()->sentence(), 'price' => fake()->numberBetween(10000, 10000000), 'stock' => fake()->numberBetween(1, 100)];
    }
}
