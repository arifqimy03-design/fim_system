<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $columns = [
        'dashboard_user_id' => 20,
        'dashboard_role' => 20,
        'fim_session_id' => 20,
        'windows_account' => 100,
        'logon_id' => 30,
        'actor_process' => 500,
        'identity_status' => 30,
        'authorization_status' => 30,
    ];

    public function up(): void
    {
        foreach ($this->columns as $name => $length) {
            if (!Schema::hasColumn('audit_logs', $name)) {
                Schema::table('audit_logs', fn (Blueprint $table) => $table->string($name, $length)->nullable());
            }
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->columns) as $name) {
            if (Schema::hasColumn('audit_logs', $name)) {
                Schema::table('audit_logs', fn (Blueprint $table) => $table->dropColumn($name));
            }
        }
    }
};