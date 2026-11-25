<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'product_condition',
        'price',
        'size',
        'image',
        'likes',
        'stock',
        'target_audience',
        'category',
        'subcategory',
        'brand',
        'description',
    ];

    protected $casts = [
        'target_audience' => 'array',
    ];
}
