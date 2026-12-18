<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Categories extends Model
{
    protected $fillable = [
        'id',
        'name',
        'slug',
        'parent_id',
        'is_active',
    ];

    public function parent()
    {
        return $this->belongsTo(Categories::class, 'parent_id');
    }
}
