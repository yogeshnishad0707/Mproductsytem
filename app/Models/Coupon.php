<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_cart_amount',
        'usage_limit',
        'used_count',
        'expires_at',
        'is_active'
    ];

    // 🔗 One coupon can be used in many orders
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('used_times')
            ->withTimestamps();
    }
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }
}
