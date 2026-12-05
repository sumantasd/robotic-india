<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'size_label',
        'variant_name',
        'mrp',
        'sale_price',
        'discount_percent',
        'display_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'mrp' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'discount_percent' => 'integer',
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public static function calculateSalePrice(float $mrp, int $discountPercent = 25): float
    {
        return round($mrp * (1 - ($discountPercent / 100)), 2);
    }
}
