<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'address_type',
        'address_label',
        'address_line1',
        'address_line2',
        'landmark',
        'city',
        'state',
        'pincode',
        'country',
        'contact_person',
        'contact_phone',
        'is_primary',
        'is_active',
        'warehouse_capacity_sqft',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    // Scopes
    public function scopeWarehouse($query)
    {
        return $query->where('address_type', 'warehouse');
    }

    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    // Helpers
    public function getFullAddressAttribute()
    {
        $address = $this->address_line1;

        if ($this->address_line2) {
            $address .= ', ' . $this->address_line2;
        }

        $address .= ', ' . $this->city . ', ' . $this->state . ' - ' . $this->pincode;

        return $address;
    }
}
