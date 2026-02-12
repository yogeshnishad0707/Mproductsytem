<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Basic details
            $table->string('name');
            $table->string('generic_name')->nullable();

            // Just IDs (NO FK)
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('salt_composition_id')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('sub_category_id')->nullable();
            $table->unsignedBigInteger('power_id')->nullable();
            $table->unsignedBigInteger('unit_id')->nullable();

            // Tax & flags
            $table->string('hsn_code', 10)->nullable();
            $table->decimal('gst_percentage', 5, 2)->default(0);
            $table->boolean('is_prescription_required')->default(0);

            // Extra info
            $table->text('description')->nullable();
            $table->text('side_effects')->nullable();
            $table->text('storage_instructions')->nullable();

            // Images
            $table->json('images')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
