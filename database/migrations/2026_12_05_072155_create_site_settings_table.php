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
            $table->string('site_name')->default('Moka Coffee House');
            $table->text('site_description')->nullable();
            $table->string('support_email')->nullable();
            $table->string('business_phone', 30)->nullable();
            $table->text('business_address')->nullable();
            $table->string('primary_color', 7)->default('#8B4513');
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->json('opening_hours')->nullable();
            $table->json('holiday_closures')->nullable();
            $table->string('timezone', 64)->default('UTC');
            $table->string('currency', 3)->default('USD');
            $table->string('date_format', 32)->default('M j, Y');
            $table->string('time_format', 16)->default('g:i A');
            $table->json('social_links')->nullable();
            $table->boolean('contact_form_notifications_enabled')->default(true);
            $table->string('contact_notification_email')->nullable();
            $table->boolean('product_notifications_enabled')->default(true);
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
