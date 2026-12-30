<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('short_description');
            $table->longText('full_description');
            $table->string('destination');
            $table->integer('duration_days');
            $table->integer('duration_nights');
            $table->decimal('price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->string('featured_image');
            $table->json('gallery_images')->nullable();
            $table->json('itinerary')->nullable();
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('max_group_size')->nullable();
            $table->integer('min_group_size')->default(1);
            $table->string('difficulty_level')->nullable();
            $table->json('best_season')->nullable();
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
            $table->json('translations')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->softDeletes();
            $table->timestamps();

            $table->index('slug');
            $table->index('destination');
            $table->index('is_featured');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
