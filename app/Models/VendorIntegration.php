<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorIntegration extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'accounting_software',
        'integration_method',
        'api_endpoint',
        'api_key',
        'api_secret',
        'tally_company_name',
        'erp_name',
        'sync_frequency',
        'last_sync_time',
        'sync_status',
        'auto_create_sales_orders',
        'auto_generate_invoices',
        'settings',
    ];

    protected $casts = [
        'last_sync_time' => 'datetime',
        'auto_create_sales_orders' => 'boolean',
        'auto_generate_invoices' => 'boolean',
        'settings' => 'array',
    ];

    // Relationships
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function integrationLogs()
    {
        return $this->hasMany(IntegrationLog::class, 'vendor_id', 'vendor_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('sync_status', 'active');
    }

    public function scopeIntegrated($query)
    {
        return $query->where('accounting_software', '!=', 'none');
    }

    // Helpers
    public function isIntegrated()
    {
        return $this->accounting_software !== 'none';
    }
}
