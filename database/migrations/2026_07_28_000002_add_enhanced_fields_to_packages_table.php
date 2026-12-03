<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->string('category')->nullable();
            $table->string('currency', 8)->default('USD');
            $table->boolean('is_price_on_request')->default(false);
            $table->string('tour_type')->nullable();
            $table->json('traveler_types')->nullable();
            $table->json('activities')->nullable();
            $table->json('gallery_meta')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('social_image')->nullable();
            $table->text('important_notes')->nullable();
            $table->text('travel_requirements')->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->text('booking_conditions')->nullable();
            $table->json('faqs')->nullable();
            $table->string('status')->default('published');
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'currency',
                'is_price_on_request',
                'tour_type',
                'traveler_types',
                'activities',
                'gallery_meta',
                'seo_title',
                'meta_description',
                'meta_keywords',
                'canonical_url',
                'social_image',
                'important_notes',
                'travel_requirements',
                'cancellation_policy',
                'booking_conditions',
                'faqs',
                'status',
            ]);
        });
    }
};
