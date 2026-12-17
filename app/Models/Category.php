<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['category_name', 'category_id'];

    /**
     * Child categories, loaded recursively (any depth).
     */
    public function subcategories()
    {
        return $this->hasMany(Category::class, 'category_id')->with('subcategories');
    }

    /**
     * Get the parent category.
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
