<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'product_id',
        'color_name',
        'color_code',
        'main_image',
        'price',
        'sale_price',
        'stock',
        'sku',
        'is_active',
    ];
    
    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];
    
    // Relationship với Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    // Relationship với variant images
    public function images()
    {
        return $this->hasMany(ProductVariantImage::class, 'variant_id')->orderBy('sort_order');
    }
    
    // Get effective price (sale price if available, otherwise regular price, otherwise product price)
    public function getEffectivePriceAttribute()
    {
        if ($this->sale_price) {
            return $this->sale_price;
        }
        if ($this->price) {
            return $this->price;
        }
        return $this->product->sale_price ?? $this->product->price;
    }
}
