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
        Schema::create('psubcategories', function (Blueprint $table) {
            $table->id();
            $table->string('category_name')->nullable();
            $table->unsignedBigInteger('cate_id')->nullable();
            $table->string('category_image')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();

            // Foreign Key Constraint
            $table->foreign('cate_id')->references('id')->on('pcategories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('psubcategories');
    }
};
