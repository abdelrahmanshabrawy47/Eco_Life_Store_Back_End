<?php

namespace App\Models;

use App\Models\Address;
use App\Models\Cart_item;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Models\Order;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    protected function phone(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value === null ? null : (strlen((string) $value) === 10 ? '0' . $value : (string) $value)
        );
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function cartItems()
    {
        return $this->hasMany(Cart_item::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }
}
