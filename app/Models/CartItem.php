<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'vendor_product_id',
        'product_name',
        'quantity',
        'unit_price',
        'gst_percentage',
        'gst_amount',
        'total_price',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
    ];

    // Relationships
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function vendorProduct()
    {
        return $this->belongsTo(VendorProduct::class);
    }

    // Helpers
    public function getTotalAttribute()
    {
        return $this->quantity * $this->unit_price;
    }
}
