<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Category extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
    ];

    /**
     * Get the products belonging to this category.
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
