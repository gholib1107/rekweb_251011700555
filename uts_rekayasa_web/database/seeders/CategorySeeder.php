<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Elektronik',
            'Aksesoris',
            'Komputer',
            'Peralatan Rumah',
            'Olahraga',
        ];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}

// \App\Models\Category::count();