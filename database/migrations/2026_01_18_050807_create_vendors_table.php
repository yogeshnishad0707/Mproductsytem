<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->string('business_name');
            $table->enum('business_type', [
                'distributor',
                'wholesaler',
                'manufacturer',
                'super_stockist',
                'importer'
            ]);
            $table->string('contact_person');
            $table->string('designation')->nullable();
            $table->string('gst_number')->unique();
            $table->string('company_registration_number')->nullable();
            $table->year('year_of_establishment')->nullable();
            $table->string('business_registration_certificate')->nullable();
            $table->string('drug_license_number')->nullable();
            $table->decimal('average_monthly_sales', 12, 2)->default(0);
            $table->enum('vendor_category', ['premium', 'verified', 'new'])->default('new');
            $table->decimal('vendor_rating', 3, 2)->default(0);
            $table->integer('total_ratings')->default(0);
            $table->integer('successful_orders')->default(0);
            $table->boolean('is_verified')->default(false);
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->date('verification_date')->nullable();
            $table->boolean('is_preferred_vendor')->default(false);
            $table->foreignId('account_manager_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->string('logo_url')->nullable();
            $table->timestamps();

            $table->index(['business_name', 'business_type', 'vendor_category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
