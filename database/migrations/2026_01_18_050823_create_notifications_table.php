<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', [
                'order',
                'invoice',
                'payment',
                'stock',
                'system',
                'promotional'
            ]);
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->enum('channel', [
                'app',
                'sms',
                'email',
                'whatsapp',
                'all'
            ])->default('app');
            $table->enum('sent_status', [
                'pending',
                'sent',
                'failed'
            ])->default('pending');
            $table->timestamps();

            $table->index(['user_id', 'is_read', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
