<?php

namespace Chayan\Recipe\Database\Seeders;

use Illuminate\Database\Seeder;
use Chayan\Recipe\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Breakfast',
            'Lunch',
            'Dinner',
            'Dessert',
            'Snacks'
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category]);
        }
    }
}
