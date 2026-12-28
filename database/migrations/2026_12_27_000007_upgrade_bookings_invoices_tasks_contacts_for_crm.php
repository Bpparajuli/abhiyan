<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'customer_id')) {
                $table->foreignId('customer_id')->nullable()->after('booking_number')->constrained('customers')->nullOnDelete();
            }
            if (!Schema::hasColumn('bookings', 'currency')) {
                $table->string('currency', 3)->default('USD')->after('number_of_travelers');
            }
            if (!Schema::hasColumn('bookings', 'exchange_rate')) {
                $table->decimal('exchange_rate', 14, 6)->default(1)->after('currency');
            }
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->unsignedBigInteger('booking_id')->nullable()->change();
            if (!Schema::hasColumn('invoices', 'customer_id')) {
                $table->foreignId('customer_id')->nullable()->after('booking_id')->constrained('customers')->nullOnDelete();
            }
            if (!Schema::hasColumn('invoices', 'currency')) {
                $table->string('currency', 3)->default('USD')->after('due_date');
            }
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_messages', 'customer_id')) {
                $table->foreignId('customer_id')->nullable()->after('id')->constrained('customers')->nullOnDelete();
            }
        });

        Schema::table('tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('tasks', 'customer_id')) {
                $table->foreignId('customer_id')->nullable()->after('booking_id')->constrained('customers')->nullOnDelete();
            }
            if (!Schema::hasColumn('tasks', 'lead_id')) {
                $table->foreignId('lead_id')->nullable()->after('customer_id')->constrained('leads')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasColumn('tasks', 'lead_id')) {
                $table->dropConstrainedForeignId('lead_id');
            }
            if (Schema::hasColumn('tasks', 'customer_id')) {
                $table->dropConstrainedForeignId('customer_id');
            }
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            if (Schema::hasColumn('contact_messages', 'customer_id')) {
                $table->dropConstrainedForeignId('customer_id');
            }
        });

        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'customer_id')) {
                $table->dropConstrainedForeignId('customer_id');
            }
            if (Schema::hasColumn('invoices', 'currency')) {
                $table->dropColumn('currency');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'customer_id')) {
                $table->dropConstrainedForeignId('customer_id');
            }
            if (Schema::hasColumn('bookings', 'currency')) {
                $table->dropColumn('currency');
            }
            if (Schema::hasColumn('bookings', 'exchange_rate')) {
                $table->dropColumn('exchange_rate');
            }
        });
    }
};
