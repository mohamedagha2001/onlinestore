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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('address');
            $table->text('about_us')->nullable(); // Short description about the shop
            $table->string('logo')->nullable(); // Path to logo image
            $table->string('favicon')->nullable(); // Path to favicon
            $table->string('currency', 10)->default('$'); // Currency symbol
            $table->string('currency_code', 3)->default('USD'); // Currency code
            $table->string('instagram')->nullable(); // Instagram URL
            $table->string('facebook')->nullable(); // Facebook URL
            $table->string('x')->nullable(); // Twitter/X URL
            $table->string('pinterest')->nullable(); // Pinterest URL
            $table->string('tiktok')->nullable(); // TikTok URL
            $table->string('whatsapp')->nullable(); // WhatsApp contact
            $table->text('shipping_policy')->nullable(); // Shipping information
            $table->text('return_policy')->nullable(); // Return policy
            $table->text('privacy_policy')->nullable(); // Privacy policy
            $table->text('terms_conditions')->nullable(); // Terms and conditions
            $table->string('meta_title')->nullable(); // For SEO
            $table->text('meta_description')->nullable(); // For SEO
            $table->string('meta_keywords')->nullable(); // For SEO
            $table->string('open_hours')->nullable(); // Store opening hours
            $table->boolean('maintenance_mode')->default(false); // For site maintenance
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
