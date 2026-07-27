<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('configured_by')->constrained('users')->onDelete('cascade');

            // Module Access - which modules this user can see/use
            $table->json('module_access')->nullable();

            // Package Permissions
            $table->enum('packages_permission', ['none', 'self_only', 'selected', 'all'])->default('none');
            $table->json('packages_selected_ids')->nullable();

            // Hotel Permissions
            $table->enum('hotels_permission', ['none', 'self_only', 'selected', 'all'])->default('none');
            $table->json('hotels_selected_ids')->nullable();

            // Transport Permissions
            $table->enum('transports_permission', ['none', 'self_only', 'selected', 'all'])->default('none');
            $table->json('transports_selected_ids')->nullable();

            // Rental Permissions
            $table->enum('rentals_permission', ['none', 'self_only', 'selected', 'all'])->default('none');
            $table->json('rentals_selected_ids')->nullable();

            // Guide Permissions
            $table->enum('guides_permission', ['none', 'self_only', 'selected', 'all'])->default('none');
            $table->json('guides_selected_ids')->nullable();

            // Booking Permissions
            $table->enum('bookings_permission', ['none', 'view_only', 'edit_self_created', 'edit_all'])->default('none');

            // Blog Permissions
            $table->enum('blog_permission', ['none', 'edit_self', 'edit_all'])->default('none');

            // Page Permissions
            $table->enum('pages_permission', ['none', 'edit_all'])->default('none');

            // Task Permissions
            $table->boolean('can_view_assigned_tasks')->default(true);
            $table->boolean('can_update_task_status')->default(true);
            $table->boolean('can_create_tasks')->default(false);
            $table->boolean('can_assign_tasks_to_others')->default(false);

            // Notification Preferences
            $table->json('notification_preferences')->nullable();

            $table->timestamps();

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_configs');
    }
};
