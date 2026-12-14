<?php

namespace App\Models;

use App\Traits\GeneratesProductCode;
use App\Traits\HashBarcodeTrait;
use MongoDB\Laravel\Eloquent\Model;

class Product extends Model
{
    use GeneratesProductCode, HashBarcodeTrait;

    protected $connection = 'mongodb';

    protected $table = 'products';

    protected $fillable = [
        'code',
        'barcode',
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
        return $this->belongsTo(Category::class, 'category_id', '_id');
    }

    /**
     * Get the order details for the product.
     */
    public function order_detail()
    {
        return $this->hasMany(OrderDetail::class, 'product_id', '_id');
    }

    /**
     * Many-to-many relationship with orders through order_details.
     */
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_details', 'product_id', 'order_id', '_id', '_id');
    }

    /**
     * Get the public URL for the uploaded product image.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
