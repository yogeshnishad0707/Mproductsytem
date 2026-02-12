<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('order_id')->constrained()->onDelete('restrict');
            $table->foreignId('vendor_id')->constrained()->onDelete('restrict');
            $table->foreignId('buyer_id')->constrained()->onDelete('restrict');
            $table->date('invoice_date');
            $table->date('due_date');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('gst_amount', 12, 2);
            $table->decimal('total_amount', 12, 2);
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->decimal('balance_due', 12, 2);
            $table->enum('payment_status', [
                'pending',
                'partial',
                'paid',
                'overdue',
                'cancelled'
            ])->default('pending');
            $table->string('tally_invoice_number')->nullable();
            $table->string('invoice_pdf_url')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['invoice_number', 'order_id', 'vendor_id', 'buyer_id']);
            $table->index(['invoice_date', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
