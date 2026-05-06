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
        Schema::table('users', function (Blueprint $table) {
            // Simplified Role: Only 'admin' or 'staff'
            $table->string('role')->default('staff')->after('password'); 

            // Department: HR, Finance, or Logistic
            $table->string('department')->nullable()->after('role');

            // Access Level: staff or manager (to differentiate within the department)
            $table->string('access_level')->default('staff')->after('department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'department', 'access_level']);
        });
    }
};