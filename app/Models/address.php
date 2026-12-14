<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\User;

use App\Models\order;

class address extends Model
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

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function orders()
    {
        return $this->hasMany(order::class, 'address_id');
    }

    
}

