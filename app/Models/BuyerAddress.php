<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuyerAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'buyer_id',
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
        'contact_email',
        'is_default_shipping',
        'is_default_billing',
        'is_active',
        'location_lat',
        'location_lng',
    ];

    protected $casts = [
        'is_default_shipping' => 'boolean',
        'is_default_billing' => 'boolean',
        'is_active' => 'boolean',
        'location_lat' => 'decimal:8',
        'location_lng' => 'decimal:8',
    ];

    // Relationships
    public function buyer()
    {
        return $this->belongsTo(Buyer::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'shipping_address_id');
    }

    // Scopes
    public function scopeShipping($query)
    {
        return $query->where('address_type', 'shipping');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Helpers
    public function getFullAddressAttribute()
    {
        $address = $this->address_line1;

        if ($this->address_line2) {
            $address .= ', ' . $this->address_line2;
        }

        if ($this->landmark) {
            $address .= ' (' . $this->landmark . ')';
        }

        $address .= ', ' . $this->city . ', ' . $this->state . ' - ' . $this->pincode;

        return $address;
    }
}
