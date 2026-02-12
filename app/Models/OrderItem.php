<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'vendor_product_id',
        'product_name',
        'batch_number',
        'expiry_date',
        'quantity',
        'unit_price',
        'gst_percentage',
        'gst_amount',
        'total_price',
        'return_quantity',
        'return_reason',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'gst_percentage' => 'decimal:2',
        'gst_amount' => 'decimal:2',
        'total_price' => 'decimal:2',
        'return_quantity' => 'integer',
        'expiry_date' => 'date',
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function vendorProduct()
    {
        return $this->belongsTo(VendorProduct::class);
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    // Helpers
    public function getSubtotalAttribute()
    {
        return $this->unit_price * $this->quantity;
    }

    public function getIsReturnedAttribute()
    {
        return $this->return_quantity > 0;
    }
}
