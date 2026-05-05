<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'description',
        'specifications',
        'cpu',
        'ram',
        'storage',
        'screen_size',
        'graphics_card',
        'operating_system',
        'color',
        'price',
        'sale_price',
        'discount_percent',
        'stock',
        'reserved_stock',
        'warranty',
        'main_image',
        'is_active',
        'is_featured',
        'is_new',
        'meta_title',
        'meta_description',
        'meta_keywords'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'reserved_stock' => 'integer',
    ];

    public function getAvailableStockAttribute(): int
    {
        return max(0, (int) $this->stock - (int) ($this->reserved_stock ?? 0));
    }

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    public function variants()
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true);
    }

    public function userViews()
    {
        return $this->hasMany(UserProductView::class);
    }

    // Accessors
    public function getFinalPriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->where('is_approved', true)->avg('rating') ?? 0;
    }

    public function getReviewCountAttribute()
    {
        return $this->reviews()->where('is_approved', true)->count();
    }

    public function getDiscountPriceAttribute()
    {
        return $this->sale_price;
    }

    public function getDiscountPercentageAttribute()
    {
        return $this->discount_percent;
    }

    public function getHasDiscountAttribute()
    {
        return $this->sale_price !== null && $this->sale_price < $this->price;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeNew($query)
    {
        return $query->where('is_new', true);
    }

    public function scopeInStock($query)
    {
        return $query->whereRaw('(stock - COALESCE(reserved_stock, 0)) > 0');
    }
}
