<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add classification to monitored_files (BASIC | GOLD)
        if (Schema::hasTable('monitored_files')) {
            Schema::table('monitored_files', function (Blueprint $table) {
                if (! Schema::hasColumn('monitored_files', 'classification')) {
                    $table->string('classification', 20)
                        ->default('BASIC')
                        ->after('target_type');
                }
            });
        }

        // 2. Create pivot table for assigning BASIC monitored_files to Staff
        if (! Schema::hasTable('monitored_file_assignments')) {
            Schema::create('monitored_file_assignments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('monitored_file_id');
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('assigned_by')->nullable();
                $table->timestamps();

                $table->unique(['monitored_file_id', 'user_id'], 'mfa_file_user_unique');
                $table->index('user_id', 'mfa_user_idx');
                $table->index('monitored_file_id', 'mfa_file_idx');
            });
        }

        // 3. Add optional RBAC columns to audit_logs (safe if already exist)
        if (Schema::hasTable('audit_logs')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                if (! Schema::hasColumn('audit_logs', 'monitored_file_id')) {
                    $table->unsignedBigInteger('monitored_file_id')->nullable()->after('id');
                }

                if (! Schema::hasColumn('audit_logs', 'classification')) {
                    $table->string('classification', 20)->nullable()->after('severity');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('monitored_file_assignments')) {
            Schema::dropIfExists('monitored_file_assignments');
        }

        if (Schema::hasTable('monitored_files') && Schema::hasColumn('monitored_files', 'classification')) {
            Schema::table('monitored_files', function (Blueprint $table) {
                $table->dropColumn('classification');
            });
        }

        if (Schema::hasTable('audit_logs')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                if (Schema::hasColumn('audit_logs', 'monitored_file_id')) {
                    $table->dropColumn('monitored_file_id');
                }

                if (Schema::hasColumn('audit_logs', 'classification')) {
                    $table->dropColumn('classification');
                }
            });
        }
    }
};
