<?php

namespace Chayan\Recipe\Database\Seeders;

use Illuminate\Database\Seeder;
use Chayan\Recipe\Models\Ingredient;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $ingredients = [
            'Eggs',
            'Milk',
            'Flour',
            'Sugar',
            'Butter',
            'Salt',
            'Chicken',
            'Tomato',
            'Cheese',
            'Onion',
            'Garlic'
        ];

        foreach ($ingredients as $ingredient) {
            Ingredient::firstOrCreate(['name' => $ingredient]);
        }
    }
}
