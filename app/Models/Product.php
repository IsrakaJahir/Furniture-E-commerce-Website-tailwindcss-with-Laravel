<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'category', 'description', 'price', 'sale_price', 'image', 'is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    /** Product pages use the slug in the URL: /products/modern-chair */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeOnSale(Builder $query): Builder
    {
        return $query->whereNotNull('sale_price');
    }

    public function isOnSale(): bool
    {
        return $this->sale_price !== null;
    }

    /** The price the customer pays (sale price if there is one). */
    public function currentPrice(): string
    {
        return $this->sale_price ?? $this->price;
    }
}
