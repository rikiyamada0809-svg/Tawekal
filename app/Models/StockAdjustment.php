<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'type',
        'quantity',
        'note',
    ];

    /**
     * Get the product that was adjusted.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
