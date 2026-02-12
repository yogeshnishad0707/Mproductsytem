<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_products', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->foreignId('vendor_id')
      ->constrained('users')
      ->onDelete('cascade');

            $table->foreignId('product_id')->constrained()->onDelete('restrict');
            $table->enum('packing_type', [
                'strip',
                'box',
                'bottle',
                'vial',
                'packet',
                'other'
            ]);
            $table->string('pack_size')->nullable();
            $table->integer('units_per_pack')->default(1);
            $table->decimal('mrp', 10, 2);
            $table->decimal('selling_price', 10, 2);
            $table->string('batch_number');
            $table->date('manufacturing_date')->nullable();
            $table->date('expiry_date');
            $table->integer('stock_quantity')->default(0);
            $table->integer('min_order_quantity')->default(1);
            $table->integer('max_order_quantity')->nullable();
            $table->boolean('is_available')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->decimal('discount_percentage', 5, 2)->default(0);
            $table->text('special_notes')->nullable();
            $table->timestamps();

            $table->unique(['vendor_id', 'product_id', 'batch_number']);
            $table->index(['vendor_id', 'is_available', 'stock_quantity']);
            $table->index('expiry_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_products');
    }
};
