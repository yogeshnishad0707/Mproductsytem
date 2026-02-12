<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        // Basic details
        'name',
        'generic_name',

        // IDs (no FK)
        'company_id',
        'salt_composition_id',
        'category_id',
        'sub_category_id',
        'power_id',
        'unit_id',

        // Tax & flags
        'hsn_code',
        'gst_percentage',
        'is_prescription_required',

        // Extra info
        'description',
        'side_effects',
        'storage_instructions',

        // Images (JSON column)
        'images',
    ];
    // Relationships

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }
    public function category()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function vendorProducts()
    {
        return $this->hasMany(VendorProduct::class);
    }

    public function activeVendorProducts()
    {
        return $this->hasMany(VendorProduct::class)->where('is_available', true);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function saltComposition()
    {
        return $this->belongsTo(Soltcomposition::class);
    }

    public function power()
    {
        return $this->belongsTo(Power::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePrescriptionRequired($query)
    {
        return $query->where('is_prescription_required', true);
    }

    // Helpers
    public function getDisplayNameAttribute()
    {
        if ($this->brand_name) {
            return $this->brand_name . ' (' . $this->name . ')';
        }

        return $this->name;
    }
}
