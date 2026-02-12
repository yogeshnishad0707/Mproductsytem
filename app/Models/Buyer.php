<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buyer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'business_type',
        'contact_person',
        'designation',
        'gst_number',
        'license_number',
        'establishment_year',
        'total_branches',
        'business_registration_number',
        'average_monthly_purchase',
        'credit_limit',
        'credit_used',
        'credit_days',
        'preferred_payment_method',
        'buyer_category',
        'is_verified',
        'verified_by',
        'verification_date',
        'notes',
        'profile_image',
        'preferences',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'establishment_year' => 'integer',
        'average_monthly_purchase' => 'decimal:2',
        'credit_limit' => 'decimal:2',
        'credit_used' => 'decimal:2',
        'preferences' => 'array',
        'verification_date' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function addresses()
    {
        return $this->hasMany(BuyerAddress::class);
    }

    public function departments()
    {
        return $this->hasMany(BuyerDepartment::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function defaultShippingAddress()
    {
        return $this->hasOne(BuyerAddress::class)->where('is_default_shipping', true);
    }

    public function defaultBillingAddress()
    {
        return $this->hasOne(BuyerAddress::class)->where('is_default_billing', true);
    }

    // Scopes
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeActive($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->where('is_active', true);
        });
    }

    // Helpers
    public function getCreditAvailableAttribute()
    {
        return $this->credit_limit - $this->credit_used;
    }
}
