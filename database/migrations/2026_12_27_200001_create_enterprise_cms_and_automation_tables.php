<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_revisions', function (Blueprint $table) {
            $table->id();
            $table->string('revisionable_type');
            $table->unsignedBigInteger('revisionable_id');
            $table->json('snapshot');
            $table->string('summary')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['revisionable_type', 'revisionable_id']);
        });

        Schema::create('url_redirects', function (Blueprint $table) {
            $table->id();
            $table->string('source_path')->unique();
            $table->string('target_path');
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->unsignedBigInteger('hits')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->index('is_active');
        });

        Schema::create('custom_forms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->json('fields');
            $table->string('success_message')->default('Thank you! Your submission has been received.');
            $table->boolean('create_lead')->default(true);
            $table->string('lead_source', 40)->default('custom_form');
            $table->string('notify_email')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('form_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_form_id')->constrained('custom_forms')->cascadeOnDelete();
            $table->json('data');
            $table->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('name')->nullable();
            $table->string('status', 20)->default('subscribed'); // subscribed, unsubscribed
            $table->string('source', 50)->default('website');
            $table->timestamp('subscribed_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('automation_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('event', 80); // lead.created, booking.confirmed, form.submitted, etc.
            $table->json('conditions')->nullable();
            $table->json('actions');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('run_count')->default(0);
            $table->timestamp('last_run_at')->nullable();
            $table->timestamps();

            $table->index(['event', 'is_active']);
        });

        // Add multi-language JSON translations column cleanly to core CMS/travel tables.
        foreach (['pages', 'blog_posts', 'packages', 'destinations'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'translations')) {
                        $table->json('translations')->nullable();
                    }
                });
            }
        }

        // Convert users.role enum to string so the 'customer' self-service portal role works everywhere.
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('staff')->change();
        });
    }

    public function down(): void
    {
        foreach (['pages', 'blog_posts', 'packages', 'destinations'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'translations')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('translations');
                });
            }
        }

        Schema::dropIfExists('automation_rules');
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('form_submissions');
        Schema::dropIfExists('custom_forms');
        Schema::dropIfExists('url_redirects');
        Schema::dropIfExists('content_revisions');
    }
};
