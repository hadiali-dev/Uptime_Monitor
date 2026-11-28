<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('monitors', function (Blueprint $table) {
            $table->timestamp('next_check_at')
                ->nullable() // Required for existing rows + whereNull('next_check_at')
                ->after('last_checked_at');

            // Composite index so your DispatchMonitorChecks query stays fast
            $table->index(['is_active', 'next_check_at']);
        });
    }

    public function down(): void
    {
        Schema::table('monitors', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'next_check_at']);
            $table->dropColumn('next_check_at');
        });
    }
};
