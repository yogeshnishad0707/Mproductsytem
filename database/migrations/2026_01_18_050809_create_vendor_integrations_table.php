<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_integrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->unique()->constrained()->onDelete('cascade');
            $table->enum('accounting_software', [
                'tally',
                'sap',
                'oracle',
                'custom_erp',
                'busy',
                'other',
                'none'
            ])->default('none');
            $table->enum('integration_method', [
                'api',
                'xml',
                'json',
                'excel',
                'manual'
            ])->default('manual');
            $table->string('api_endpoint')->nullable();
            $table->string('api_key')->nullable();
            $table->string('api_secret')->nullable();
            $table->string('tally_company_name')->nullable();
            $table->string('erp_name')->nullable();
            $table->enum('sync_frequency', [
                'realtime',
                'hourly',
                'daily',
                'manual'
            ])->default('realtime');
            $table->timestamp('last_sync_time')->nullable();
            $table->enum('sync_status', [
                'active',
                'inactive',
                'failed'
            ])->default('active');
            $table->boolean('auto_create_sales_orders')->default(true);
            $table->boolean('auto_generate_invoices')->default(true);
            $table->json('settings')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_integrations');
    }
};
