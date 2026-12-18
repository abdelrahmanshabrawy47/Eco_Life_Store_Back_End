<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\User;

use App\Models\Order;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Address extends Model
{
    protected $fillable = [
        'id',
        'user_id',
        'recipient_name',
        'phone',
        'city',
        'street',
        'postal_code',
        'is_default',
    ];

    protected function phone(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value === null ? null : (strlen((string) $value) === 10 ? '0' . $value : (string) $value)
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'address_id');
    }

    
}

