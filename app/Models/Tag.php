<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = [
        'tag',
        'visit_count',
    ];

    protected $casts = [
        'visit_count' => 'integer',
    ];

    // public function items()
    // {
    //     return $this->belongsToMany(Product::class)->using(ProductTag::class);
    // }
}
