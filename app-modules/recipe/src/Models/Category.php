<?php

namespace Chayan\Recipe\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Get all recipes under this category.
     */
    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }
}
