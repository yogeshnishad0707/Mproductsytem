<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuyerDepartment extends Model
{
    use HasFactory;

    protected $fillable = [
        'buyer_id',
        'department_name',
        'department_type',
        'address_id',
        'contact_person',
        'contact_phone',
        'email',
        'department_head',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function buyer()
    {
        return $this->belongsTo(Buyer::class);
    }

    public function address()
    {
        return $this->belongsTo(BuyerAddress::class, 'address_id');
    }
}
