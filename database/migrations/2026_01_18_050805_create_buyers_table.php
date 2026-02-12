<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->string('business_name');
            $table->enum('business_type', [
                'hospital',
                'clinic',
                'medical_store',
                'pharmacy_chain',
                'individual_pharmacy',
                'diagnostic_center'
            ]);
            $table->string('contact_person');
            $table->string('designation')->nullable();
            $table->string('gst_number')->nullable();
            $table->string('license_number')->nullable();
            $table->year('establishment_year')->nullable();
            $table->integer('total_branches')->default(1);
            $table->string('business_registration_number')->nullable();
            $table->decimal('average_monthly_purchase', 12, 2)->default(0);
            $table->decimal('credit_limit', 12, 2)->default(0);
            $table->decimal('credit_used', 12, 2)->default(0);
            $table->integer('credit_days')->default(30);
            $table->enum('preferred_payment_method', [
                'credit',
                'prepaid',
                'cash_on_delivery',
                'bank_transfer'
            ])->default('credit');
            $table->enum('buyer_category', [
                'platinum',
                'gold',
                'silver',
                'regular'
            ])->default('regular');
            $table->boolean('is_verified')->default(false);
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->date('verification_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('profile_image')->nullable();
            $table->json('preferences')->nullable();
            $table->timestamps();

            $table->index(['business_name', 'business_type', 'gst_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyers');
    }
};
