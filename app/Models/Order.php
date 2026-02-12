<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'buyer_id',
        'vendor_id',
        'shipping_address_id',
        'billing_address_id',
        'total_amount',
        'discount_amount',
        'gst_amount',
        'shipping_charge',
        'final_amount',
        'payment_status',
        'order_status',
        'payment_method',
        'delivery_instructions',
        'expected_delivery_date',
        'actual_delivery_date',
        'vendor_notes',
        'buyer_notes',
        'cancellation_reason',
        'cancelled_by',
        'integration_status',
        'tally_order_number',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'gst_amount' => 'decimal:2',
        'shipping_charge' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'expected_delivery_date' => 'date',
        'actual_delivery_date' => 'date',
    ];

    // Relationships
    public function buyer()
    {
        return $this->belongsTo(Buyer::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function shippingAddress()
    {
        return $this->belongsTo(BuyerAddress::class, 'shipping_address_id');
    }

    public function billingAddress()
    {
        return $this->belongsTo(BuyerAddress::class, 'billing_address_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function cancelledBy()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    // Scopes
    public function scopePlaced($query)
    {
        return $query->where('order_status', 'placed');
    }

    public function scopeDelivered($query)
    {
        return $query->where('order_status', 'delivered');
    }

    public function scopePending($query)
    {
        return $query->whereNotIn('order_status', ['delivered', 'cancelled']);
    }

    public function scopeByBuyer($query, $buyerId)
    {
        return $query->where('buyer_id', $buyerId);
    }

    public function scopeByVendor($query, $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    // Helpers
    public function canBeCancelled()
    {
        return in_array($this->order_status, ['draft', 'placed', 'confirmed']);
    }

    public function updateStatus($status, $notes = null, $changedBy = null)
    {
        $this->order_status = $status;
        $this->save();

        // Record status change
        OrderStatusHistory::create([
            'order_id' => $this->id,
            'status' => $status,
            'notes' => $notes,
            'changed_by' => $changedBy,
            // 'changed_by' => $changedBy ?? auth()->user()->id,
        ]);

        return $this;
    }
}
