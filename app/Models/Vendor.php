<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'business_type',
        'contact_person',
        'designation',
        'gst_number',
        'company_registration_number',
        'year_of_establishment',
        'business_registration_certificate',
        'drug_license_number',
        'average_monthly_sales',
        'vendor_category',
        'vendor_rating',
        'total_ratings',
        'successful_orders',
        'is_verified',
        'verified_by',
        'verification_date',
        'is_preferred_vendor',
        'account_manager_id',
        'notes',
        'logo_url',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_preferred_vendor' => 'boolean',
        'year_of_establishment' => 'integer',
        'average_monthly_sales' => 'decimal:2',
        'vendor_rating' => 'decimal:2',
        'successful_orders' => 'integer',
        'verification_date' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function addresses()
    {
        return $this->hasMany(VendorAddress::class);
    }

    public function integration()
    {
        return $this->hasOne(VendorIntegration::class);
    }

    public function bankDetails()
    {
        return $this->hasMany(VendorBankDetail::class);
    }

    public function operationalAreas()
    {
        return $this->hasMany(VendorOperationalArea::class);
    }

    public function vendorProducts()
    {
        return $this->hasMany(VendorProduct::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function accountManager()
    {
        return $this->belongsTo(User::class, 'account_manager_id');
    }

    public function primaryBankDetail()
    {
        return $this->hasOne(VendorBankDetail::class)->where('is_primary', true);
    }

    // Scopes
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopePreferred($query)
    {
        return $query->where('is_preferred_vendor', true);
    }

    public function scopeActive($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->where('is_active', true);
        });
    }

    // Helpers
    public function getAverageRatingAttribute()
    {
        if ($this->total_ratings == 0) return 0;
        return $this->vendor_rating;
    }
}
