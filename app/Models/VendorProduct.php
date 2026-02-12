<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'product_id',
        'packing_type',
        'pack_size',
        'units_per_pack',
        'mrp',
        'selling_price',
        'batch_number',
        'manufacturing_date',
        'expiry_date',
        'stock_quantity',
        'min_order_quantity',
        'max_order_quantity',
        'is_available',
        'is_verified',
        'discount_percentage',
        'special_notes',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_verified' => 'boolean',
        'mrp' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'min_order_quantity' => 'integer',
        'max_order_quantity' => 'integer',
        'units_per_pack' => 'integer',
        'discount_percentage' => 'decimal:2',
        'manufacturing_date' => 'date',
        'expiry_date' => 'date',
    ];

    // Relationships
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)
            ->where('stock_quantity', '>', 0)
            ->whereDate('expiry_date', '>', now());
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeExpiringSoon($query, $days = 90)
    {
        return $query->whereDate('expiry_date', '<=', now()->addDays($days))
            ->whereDate('expiry_date', '>', now());
    }

    // Helpers
    public function getDiscountedPriceAttribute()
    {
        return $this->selling_price * (1 - ($this->discount_percentage / 100));
    }

    public function getIsInStockAttribute()
    {
        return $this->stock_quantity > 0 && $this->is_available;
    }

    public function getIsExpiredAttribute()
    {
        return $this->expiry_date <= now();
    }

    public function getExpiryStatusAttribute()
    {
        if ($this->expiry_date <= now()) {
            return 'expired';
        } elseif ($this->expiry_date <= now()->addDays(30)) {
            return 'expiring_soon';
        } else {
            return 'valid';
        }
    }
}
