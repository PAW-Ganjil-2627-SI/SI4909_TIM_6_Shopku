<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'id_gudang',
    ];

    protected $casts = [
        'target_audience' => 'array',
    ];
    public const UPDATED_AT = null;   // tabel hanya punya created_at

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'stock' => 'integer',
            'likes' => 'integer',
            'active' => 'boolean',
        ];
    }

    public function gudang(): BelongsTo
    {
        return $this->belongsTo(Gudang::class, 'id_gudang', 'id_gudang');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function imageUrl(): string
    {
        return asset('products/'.basename($this->image_path));
    }
}

