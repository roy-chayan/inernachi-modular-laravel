<?php

namespace Chayan\Recipe\Http\Controllers;

use Chayan\Recipe\Models\Recipe;
use Chayan\Recipe\Models\Category;
use Chayan\Recipe\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class RecipeController extends Controller
{
    /**
     * Display a listing of recipes.
     */
    public function index()
    {
        $recipes = Recipe::with(['category', 'ingredients'])->get();
        return view('recipe::recipes.index', compact('recipes'));
    }

    /**
     * Show the form for creating a new recipe.
     */
    public function create()
    {
        $categories = Category::all();
        $ingredients = Ingredient::all();
        return view('recipe::recipes.create', compact('categories', 'ingredients'));
    }

    /**
     * Store a newly created recipe.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'instructions' => 'nullable|string',
            'ingredients' => 'nullable|array',
            'ingredients.*' => 'exists:ingredients,id'
        ]);

        $recipe = Recipe::create($request->only(['title', 'category_id', 'instructions']));

        // Attach ingredients via pivot table with optional quantity
        if ($request->filled('ingredients')) {
            $syncData = [];
            foreach ($request->ingredients as $id) {
                $syncData[$id] = ['quantity' => '1 unit']; // example quantity
            }
            $recipe->ingredients()->sync($syncData);
        }

        return redirect()->route('recipe.index')->with('success', 'Recipe created successfully.');
    }

    /**
     * Show the form for editing the specified recipe.
     */
    public function edit(Recipe $recipe)
    {
        $categories = Category::all();
        $ingredients = Ingredient::all();
        $selectedIngredients = $recipe->ingredients->pluck('id')->toArray();

        return view('recipe::recipes.edit', compact('recipe', 'categories', 'ingredients', 'selectedIngredients'));
    }

    /**
     * Update the specified recipe.
     */
    public function update(Request $request, Recipe $recipe)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'instructions' => 'nullable|string',
            'ingredients' => 'nullable|array',
            'ingredients.*' => 'exists:ingredients,id'
        ]);

        $recipe->update($request->only(['title', 'category_id', 'instructions']));

        // Sync ingredients
        $syncData = [];
        if ($request->filled('ingredients')) {
            foreach ($request->ingredients as $id) {
                $syncData[$id] = ['quantity' => '1 unit'];
            }
        }
        $recipe->ingredients()->sync($syncData);

        return redirect()->route('recipe.index')->with('success', 'Recipe updated successfully.');
    }

    /**
     * Remove the specified recipe.
     */
    public function destroy(Recipe $recipe)
    {
        $recipe->delete();
        return redirect()->route('recipe.index')->with('success', 'Recipe deleted successfully.');
    }
}
