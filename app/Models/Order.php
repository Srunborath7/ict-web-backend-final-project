<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Order extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'status',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'float',
        ];
    }

    /**
     * Get the user that placed the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', '_id');
    }

    /**
     * Get the order details for the order.
     */
    public function order_detail()
    {
        return $this->hasMany(OrderDetail::class, 'order_id', '_id');
    }

    /**
     * Many-to-many relationship with products through order_details.
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_details', 'order_id', 'product_id', '_id', '_id');
    }
}
