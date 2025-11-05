<?php

namespace Chayan\Recipe\Database\Seeders;

use Illuminate\Database\Seeder;
use Chayan\Recipe\Models\Recipe;
use Chayan\Recipe\Models\Category;
use Chayan\Recipe\Models\Ingredient;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $recipes = [
            [
                'title' => 'Pancakes',
                'category' => 'Breakfast',
                'instructions' => 'Mix ingredients and cook on a pan.'
            ],
            [
                'title' => 'Grilled Chicken',
                'category' => 'Lunch',
                'instructions' => 'Marinate chicken and grill until cooked.'
            ],
            [
                'title' => 'Cheesecake',
                'category' => 'Dessert',
                'instructions' => 'Prepare crust, mix cream cheese, bake, and chill.'
            ]
        ];

        foreach ($recipes as $r) {
            $category = Category::where('name', $r['category'])->first();

            $recipe = Recipe::create([
                'title' => $r['title'],
                'category_id' => $category->id ?? null,
                'instructions' => $r['instructions'],
            ]);

            // Attach 3 random ingredients to each recipe with optional quantity
            $ingredientIds = Ingredient::inRandomOrder()->take(3)->pluck('id')->toArray();
            $syncData = [];
            foreach ($ingredientIds as $id) {
                $syncData[$id] = ['quantity' => '1 unit']; // example quantity
            }
            $recipe->ingredients()->sync($syncData);
        }
    }
}
