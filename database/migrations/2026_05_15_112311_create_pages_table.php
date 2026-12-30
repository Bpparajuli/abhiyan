<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();

            $table->string('name');   // home, about, contact
            $table->string('title');

            $table->string('slug')->unique();

            $table->json('sections')->nullable(); // page builder

            $table->text('custom_css')->nullable();

            $table->json('seo')->nullable();

            $table->string('template')->default('default');

            $table->boolean('is_active')->default(true);
            $table->json('translations')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->softDeletes();
            $table->timestamps();

            $table->index('slug');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
