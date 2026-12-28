<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'finance_tables',
            'crm_tables',
            'content_tables',
            'communication_tables',
            'settings_tables',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }

    public function down(): void
    {
        // Intentionally left blank; these were empty placeholder tables.
    }
};
