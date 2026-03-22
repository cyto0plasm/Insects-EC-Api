<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
     protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'image_path',
    ];

    /**
     * A category can have many products
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Self-referencing: a category can have child categories
     */
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

      // Recursive: all descendants, not just direct children
    public function allChildren()
    {
        return $this->hasMany(Category::class, 'parent_id')->with('allChildren');
    }


    /**
     * Self-referencing: a category can belong to a parent
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
}
