<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'subtotal',
        'shipping_cost',
        'tax',
        'discount',
        'combo_discount',
        'voucher_code',
        'total',
        'payment_method',
        'payment_status',
        'status',
        'notes',
        'paid_at',
        'shipped_at',
        'delivered_at'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'combo_discount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    public function scopeShipped($query)
    {
        return $query->where('status', 'shipped');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    // Methods
    public static function generateOrderNumber()
    {
        $prefix = 'ORD';
        $date = date('Ymd');
        $random = strtoupper(substr(md5(uniqid()), 0, 6));
        return $prefix . $date . $random;
    }

    /**
     * Get timestamp for a specific status
     */
    public function getStatusTimestamp($status)
    {
        switch ($status) {
            case 'pending':
                return $this->created_at;
            case 'confirmed':
                // Assuming confirmed shortly after pending, or use a specific field if available.
                // For now, if status is beyond pending, we return created_at + small buffer or updated_at if current
                return $this->status !== 'pending' ? $this->created_at : null; 
            case 'shipping':
                return $this->shipped_at;
            case 'delivered':
                return $this->delivered_at;
            case 'completed':
                // If we don't have completed_at, use delivered_at or updated_at if status is completed
                return $this->status === 'completed' ? $this->updated_at : null;
            case 'cancelled':
                return $this->status === 'cancelled' ? $this->updated_at : null;
            default:
                return null;
        }
    }
}
