<?php

namespace App\Models;

use App\Traits\GeneratesProductCode;
use MongoDB\Laravel\Eloquent\Model;

class Product extends Model
{
    use GeneratesProductCode;

    protected $connection = 'mongodb';

    protected $table = 'products';

    protected $fillable = [
        'code',
        'category_id',
        'name',
        'qty',
        'price',
        'discount',
        'description',
        'image',
    ];

    protected $appends = [
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'price' => 'float',
            'discount' => 'float',
        ];
    }

    /**
     * Get the category that owns the product.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Get the public URL for the uploaded product image.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
