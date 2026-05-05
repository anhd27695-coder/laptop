<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        // flash sale related
        'flash_sale_id',
        'flash_price',
    ];

    protected $casts = [
        'flash_price' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Accessors
    public function getSubtotalAttribute()
    {
        // use flash_price if it exists (item added from a flash sale)
        $unit = $this->flash_price !== null ? $this->flash_price : $this->product->price;
        return $unit * $this->quantity;
    }
}
