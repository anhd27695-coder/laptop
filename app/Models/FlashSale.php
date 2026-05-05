<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FlashSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'start_at',
        'end_at',
        'is_active',
        'banner_image',
        'max_discount_percentage',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function products(): HasMany
    {
        return $this->hasMany(FlashSaleProduct::class);
    }

    public function activeProducts(): HasMany
    {
        return $this->hasMany(FlashSaleProduct::class)->where('is_active', true);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInProgress($query)
    {
        $now = Carbon::now();
        return $query->where('start_at', '<=', $now)
                     ->where('end_at', '>=', $now)
                     ->where('is_active', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_at', '>', Carbon::now())
                     ->where('is_active', true);
    }

    public function scopePast($query)
    {
        return $query->where('end_at', '<', Carbon::now());
    }

    // Accessors
    public function getStatusAttribute(): string
    {
        $now = Carbon::now();
        
        if ($this->start_at > $now) {
            return 'upcoming';
        } elseif ($this->end_at < $now) {
            return 'past';
        } else {
            return 'active';
        }
    }

    public function getTimeRemainingAttribute(): ?string
    {
        $now = Carbon::now();
        
        if ($this->end_at < $now) {
            return null;
        }

        return $this->end_at->diffForHumans($now);
    }

    public function getTotalSalesAttribute(): int
    {
        if ($this->relationLoaded('products')) {
            return $this->products->where('is_active', true)->sum('sold_quantity');
        }
        return $this->activeProducts()->sum('sold_quantity');
    }

    public function getTotalStockAttribute(): int
    {
        if ($this->relationLoaded('products')) {
            return $this->products->where('is_active', true)->sum('stock_quantity');
        }
        return $this->activeProducts()->sum('stock_quantity');
    }

    public function getRemainingStockAttribute(): int
    {
        return max(0, $this->total_stock - $this->total_sales);
    }

    public function getProgressPercentageAttribute(): int
    {
        if ($this->total_stock === 0) {
            return 0;
        }
        return (int) min(($this->total_sales / $this->total_stock) * 100, 100);
    }

    public function getTotalRevenueAttribute(): float
    {
        if ($this->relationLoaded('products')) {
            return (float) $this->products
                ->where('is_active', true)
                ->sum(function ($product) {
                    return ((float)$product->flash_price) * $product->sold_quantity;
                });
        }
        
        $result = DB::table('flash_sale_products')
            ->where('flash_sale_id', $this->id)
            ->where('is_active', true)
            ->selectRaw('SUM(CAST(flash_price as DECIMAL(12,2)) * sold_quantity) as total')
            ->first();
        
        return (float) ($result?->total ?? 0);
    }

    public function isActive(): bool
    {
        return $this->is_active && 
               $this->start_at <= Carbon::now() && 
               $this->end_at >= Carbon::now();
    }
}
