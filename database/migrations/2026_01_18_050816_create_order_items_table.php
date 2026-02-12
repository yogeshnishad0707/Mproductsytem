<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('vendor_product_id')->constrained()->onDelete('restrict');
            $table->string('product_name');
            $table->string('batch_number');
            $table->date('expiry_date');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('gst_percentage', 5, 2);
            $table->decimal('gst_amount', 10, 2);
            $table->decimal('total_price', 10, 2);
            $table->integer('return_quantity')->default(0);
            $table->text('return_reason')->nullable();
            $table->timestamps();

            $table->index('order_id');
            $table->index(['vendor_product_id', 'batch_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
