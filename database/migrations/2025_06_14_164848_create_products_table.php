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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('category_id')->constrained();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('new_price', 10, 2)->nullable(); // Original price for discounts
            $table->string('barcode')->nullable(); // EAN/UPC barcode
            $table->boolean('is_active')->nullable()->default(false);
            $table->boolean('is_featured')->nullable()->default(false);
            $table->boolean('best_seller')->nullable()->default(false);
            $table->string('image')->nullable(); // Main product image
            $table->json('gallery')->nullable(); // Array of image paths
            $table->foreignId('category_id')->constrained()->OnDelete('is null');
            $table->foreignId('season_id')->constrained()->nullable();
            $table->foreignId('age_group_id')->constrained()->nullable();
            $table->foreignId('gender_id')->constrained()->nullable();
            $table->softDeletes(); // For archiving products
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
