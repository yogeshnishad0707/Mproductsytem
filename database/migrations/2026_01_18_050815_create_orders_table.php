<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('buyer_id')->constrained()->onDelete('restrict');
            $table->foreignId('vendor_id')->constrained()->onDelete('restrict');
            $table->foreignId('shipping_address_id')->constrained('buyer_addresses')->onDelete('restrict');
            $table->foreignId('billing_address_id')->constrained('buyer_addresses')->onDelete('restrict');
            $table->decimal('total_amount', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('gst_amount', 12, 2)->default(0);
            $table->decimal('shipping_charge', 10, 2)->default(0);
            $table->decimal('final_amount', 12, 2);
            $table->enum('payment_status', [
                'pending',
                'paid',
                'partially_paid',
                'cancelled',
                'refunded'
            ])->default('pending');
            $table->enum('order_status', [
                'draft',
                'placed',
                'confirmed',
                'processing',
                'dispatched',
                'delivered',
                'cancelled',
                'returned'
            ])->default('draft');
            $table->enum('payment_method', [
                'cash_on_delivery',
                'online',
                'credit',
                'bank_transfer'
            ])->default('credit');
            $table->text('delivery_instructions')->nullable();
            $table->date('expected_delivery_date')->nullable();
            $table->date('actual_delivery_date')->nullable();
            $table->text('vendor_notes')->nullable();
            $table->text('buyer_notes')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('integration_status', [
                'pending',
                'synced',
                'failed',
                'not_required'
            ])->default('pending');
            $table->string('tally_order_number')->nullable();
            $table->timestamps();

            $table->index(['order_number', 'buyer_id', 'vendor_id']);
            $table->index(['order_status', 'payment_status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
