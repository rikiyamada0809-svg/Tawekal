<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'image',
        'stock',
        'unit_name',
        'sales_type',
        'price_main',
        'price_unit',
        'price_half_pack',
        'qty_half_pack',
        'price_pack',
        'price_renteng',
        'qty_per_pack',
        'sku',
        'description',
    ];

    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the stock adjustments for the product.
     */
    public function adjustments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StockAdjustment::class);
    }
}
