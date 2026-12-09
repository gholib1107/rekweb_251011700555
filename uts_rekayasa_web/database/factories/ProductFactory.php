<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::query()
                ->inRandomOrder()
                ->value('id'),

            'title' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(10000, 10000000),
            'stock' => fake()->numberBetween(1, 100),
        ];
    }
}
