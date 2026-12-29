<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('monitored_file_assignments', 'assigned_at')) {
            return;
        }

        // Staff who already have access start from the moment this migration runs
        Schema::table('monitored_file_assignments', fn (Blueprint $table) => $table->timestamp('assigned_at')->useCurrent());
    }

    public function down(): void
    {
        if (Schema::hasColumn('monitored_file_assignments', 'assigned_at')) {
            Schema::table('monitored_file_assignments', fn (Blueprint $table) => $table->dropColumn('assigned_at'));
        }
    }
};