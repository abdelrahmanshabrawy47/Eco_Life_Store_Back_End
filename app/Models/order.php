<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    protected $fillable = [
        'id',
        'user_id',
        'address_id',
        'order_number',
        'status',
        'payment_method',
        'payment_status',
        'total_amount',
        'discount',
        'shipping_fee',
        'total',
        'placed_at',
    ];

    public function user()
    {
        return $this->belongsTo(user::class, 'user_id');
    }

    public function address()
    {
        return $this->belongsTo(address::class, 'address_id');
    }

    public function items()
    {
        return $this->hasMany(order_item::class);
    }
}
