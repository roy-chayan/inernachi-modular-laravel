<?php

namespace Chayan\Recipe\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Recipes that use this ingredient (many-to-many).
     */
    public function recipes()
    {
        return $this->belongsToMany(
            Recipe::class,
            'recipe_ingredient',
            'ingredient_id',
            'recipe_id'
        )->withPivot('quantity')->withTimestamps();
    }
}
