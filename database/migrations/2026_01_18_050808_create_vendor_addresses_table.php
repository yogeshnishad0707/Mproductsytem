<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->enum('address_type', [
                'registered',
                'office',
                'warehouse',
                'dispatch'
            ])->default('warehouse');
            $table->string('address_label')->nullable();
            $table->string('address_line1');
            $table->string('address_line2')->nullable();
            $table->string('landmark')->nullable();
            $table->string('city');
            $table->string('state');
            $table->string('pincode');
            $table->string('country')->default('India');
            $table->string('contact_person')->nullable();
            $table->string('contact_phone')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('warehouse_capacity_sqft')->nullable();
            $table->timestamps();

            $table->index(['vendor_id', 'address_type']);
            $table->unique(['vendor_id', 'is_primary']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_addresses');
    }
};
