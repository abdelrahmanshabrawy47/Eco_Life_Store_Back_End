<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\categories;

use App\Models\cart_item;


class product extends Model
{
    protected $fillable = [
        'id',
        'category_id',
        'name',
        'slug',
        'price',
        'stock',
        'image',
        'is_active',
        'material',
        'eco_score',
        'carboon_footprint_kg',
    ];

    public function category()
    {
        return $this->belongsTo(categories::class, 'category_id');
    }

    public function cartItems()
    {
        return $this->hasMany(cart_item::class);
    }
}
