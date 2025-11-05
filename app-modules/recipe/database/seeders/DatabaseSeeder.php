<?php

namespace  Chayan\Recipe\Database\Seeders;

use Chayan\Recipe\Database\Seeders\CategorySeeder;
use Chayan\Recipe\Database\Seeders\IngredientSeeder;
use Chayan\Recipe\Database\Seeders\RecipeSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CategorySeeder::class);
        $this->call(IngredientSeeder::class);
        $this->call(RecipeSeeder::class);
    }
}
