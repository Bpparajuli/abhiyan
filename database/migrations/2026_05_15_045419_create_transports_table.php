<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transports', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('name');
            $table->text('short_description')->nullable();
            $table->string('company_name')->nullable();
            $table->string('from_location');
            $table->string('to_location');
            $table->integer('distance_km')->nullable();
            $table->integer('duration_hours')->nullable();
            $table->decimal('price_per_person', 10, 2);
            $table->decimal('private_price', 10, 2)->nullable();
            $table->integer('capacity')->nullable();
            $table->json('departure_times')->nullable();
            $table->json('amenities')->nullable();
            $table->json('images')->nullable();
            $table->string('featured_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->softDeletes();
            $table->timestamps();

            $table->index('type');
            $table->index('from_location');
            $table->index('to_location');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transports');
    }
};
