<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class categories extends Model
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
        return $this->belongsTo(categories::class, 'parent_id');
    }
}
