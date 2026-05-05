<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlashSaleProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'flash_sale_id',
        'product_id',
        'original_price',
        'flash_price',
        'discount_percentage',
        'stock_quantity',
        'sold_quantity',
        'reserved_quantity',
        'priority',
        'is_active',
    ];

    protected $casts = [
        'original_price' => 'decimal:2',
        'flash_price' => 'decimal:2',
        'is_active' => 'boolean',
        'reserved_quantity' => 'integer',
    ];

    // Relationships
    public function flashSale(): BelongsTo
    {
        return $this->belongsTo(FlashSale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 'sold_quantity');
    }

    public function scopePopular($query)
    {
        return $query->orderBy('sold_quantity', 'desc');
    }

    // Accessors
    public function getRemainingStockAttribute(): int
    {
        $reserved = (int) ($this->reserved_quantity ?? 0);
        return max(0, (int) $this->stock_quantity - (int) $this->sold_quantity - $reserved);
    }

    public function getStockPercentageAttribute(): int
    {
        if ($this->stock_quantity == 0) {
            return 0;
        }
        return (int) (($this->sold_quantity / $this->stock_quantity) * 100);
    }

    public function getPriceSavingsAttribute(): float
    {
        return $this->original_price - $this->flash_price;
    }

    public function getIsOutOfStockAttribute(): bool
    {
        return $this->remaining_stock === 0;
    }

    // Methods
    public function decrementStock(int $quantity = 1): bool
    {
        if ($this->remaining_stock >= $quantity) {
            $this->increment('sold_quantity', $quantity);
            return true;
        }
        return false;
    }

    public function incrementStock(int $quantity = 1): void
    {
        $this->decrement('sold_quantity', $quantity);
    }
}
