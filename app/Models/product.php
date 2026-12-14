<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Categories;

use App\Models\Cart_item;


class Product extends Model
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
        return $this->belongsTo(Categories::class, 'category_id');
    }

    public function cartItems()
    {
        return $this->hasMany(Cart_item::class);
    }
}
