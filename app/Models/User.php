<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use HasFactory;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'type',
        'is_active',
        'is_verified',
        'verification_token',
        'reset_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'verification_token',
        'reset_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
        'locked_until' => 'datetime',
    ];

    // Relationships
    public function buyer()
    {
        return $this->hasOne(Buyer::class);
    }

    public function vendor()
    {
        return $this->hasOne(Vendor::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function vendorOrders()
    {
        return $this->hasMany(Order::class, 'vendor_id');
    }

    // Scopes
    public function scopeBuyers($query)
    {
        return $query->where('type', 'buyer');
    }

    public function scopeVendors($query)
    {
        return $query->where('type', 'vendor');
    }

    public function scopeAdmins($query)
    {
        return $query->where('type', 'admin');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Helper Methods
    public function isBuyer()
    {
        return $this->type === 'buyer';
    }

    public function isVendor()
    {
        return $this->type === 'vendor';
    }

    public function isAdmin()
    {
        return $this->type === 'admin' || $this->hasRole('super_admin');
    }

    public function isSuperAdmin()
    {
        return $this->hasRole('super_admin');
    }

    public function getDisplayNameAttribute()
    {
        if ($this->isBuyer() && $this->buyer) {
            return $this->buyer->business_name;
        }

        if ($this->isVendor() && $this->vendor) {
            return $this->vendor->business_name;
        }

        return $this->name;
    }

    public function coupons()
    {
        return $this->belongsToMany(Coupon::class)
            ->withPivot('used_times')
            ->withTimestamps();
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
