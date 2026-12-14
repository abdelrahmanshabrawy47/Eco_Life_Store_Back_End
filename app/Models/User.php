<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


use App\Models\Address;

use App\Models\Cart_item;

class User extends Model
{
    protected $fillable = [
        'id',
        'name',
        'email',
        'password',
        'phone',
        'is_admin',
    ];

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function cartItems()
    {
        return $this->hasMany(Cart_item::class);
    }
}
