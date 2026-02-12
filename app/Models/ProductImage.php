<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'images',

    ];

    protected $casts = [
        'display_order' => 'integer',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }


    // Scopes
    public function scopePrimary($query)
    {
        return $query->where('image_type', 'primary')->orderBy('display_order');
    }
}
