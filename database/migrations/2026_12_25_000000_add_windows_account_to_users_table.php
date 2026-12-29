<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'windows_account')) {
            Schema::table('users', function (Blueprint $table) {
                // One Windows account can belong to only one FIM user (empty values are allowed to repeat).
                $table->string('windows_account', 100)->nullable()->unique()->after('role');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'windows_account')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['windows_account']);
                $table->dropColumn('windows_account');
            });
        }
    }
};
