<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorOperationalArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'city',
        'state',
        'pincode_range_start',
        'pincode_range_end',
        'delivery_time_days',
        'min_order_value',
        'delivery_charge',
        'free_delivery_above',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'min_order_value' => 'decimal:2',
        'delivery_charge' => 'decimal:2',
        'free_delivery_above' => 'decimal:2',
    ];

    // Relationships
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
