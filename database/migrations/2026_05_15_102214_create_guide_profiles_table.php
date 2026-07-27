<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guide_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('bio');
            $table->json('languages')->nullable();           // ['English', 'Spanish', 'French']
            $table->json('specializations')->nullable();     // ['trekking', 'city_tours', 'wildlife']
            $table->integer('years_experience')->default(0);
            $table->json('certifications')->nullable();
            $table->json('availability')->nullable();        // Days of week, time slots
            $table->decimal('daily_rate', 10, 2);
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->json('reviews_summary')->nullable();     // {average_rating: 4.8, total: 127}
            $table->json('portfolio_images')->nullable();
            $table->string('profile_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->softDeletes();
            $table->timestamps();

            $table->index('slug');
            $table->index('is_active');
            $table->index('is_featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guide_profiles');
    }
};
