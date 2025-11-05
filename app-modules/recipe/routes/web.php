<?php

use Illuminate\Support\Facades\Route;
use Chayan\Recipe\Http\Controllers\RecipeController;

Route::middleware('web')->prefix('recipes')->name('recipe.')->group(function () {
    Route::get('/', [RecipeController::class, 'index'])->name('index');
    Route::get('/create', [RecipeController::class, 'create'])->name('create');
    Route::post('/', [RecipeController::class, 'store'])->name('store');
    Route::get('/{recipe}/edit', [RecipeController::class, 'edit'])->name('edit');
    Route::put('/{recipe}', [RecipeController::class, 'update'])->name('update');
    Route::delete('/{recipe}', [RecipeController::class, 'destroy'])->name('destroy');
});
