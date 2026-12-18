<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\User;

use App\Models\Address;

use App\Models\Order_item;

class Order extends Model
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
        return $this->belongsTo(User::class, 'user_id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function items()
    {
        return $this->hasMany(Order_item::class);
    }
}
