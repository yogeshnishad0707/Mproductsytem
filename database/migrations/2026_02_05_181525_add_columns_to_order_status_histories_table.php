<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();

            // 🔗 Order relation
            $table->foreignId('order_id')
                ->constrained()
                ->onDelete('cascade');

            // 📌 Order status
            $table->string('status');

            // 👤 User who changed status
            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // 📝 Optional remarks
            $table->text('remarks')->nullable();

            $table->timestamps();

            // ⚡ Index
            $table->index('order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};
