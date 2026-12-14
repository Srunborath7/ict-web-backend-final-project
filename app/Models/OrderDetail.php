<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class OrderDetail extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'order_details';

    protected $fillable = [
        'order_id',
        'product_id',
        'qty',
        'price',
        'discount',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'price' => 'float',
            'discount' => 'float',
            'subtotal' => 'float',
        ];
    }

    /**
     * Get the order that owns this detail.
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', '_id');
    }

    /**
     * Get the product for this order detail.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', '_id');
    }
}
