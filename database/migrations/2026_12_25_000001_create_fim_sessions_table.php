<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('fim_sessions')) {
            Schema::create('fim_sessions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('windows_account', 100)->nullable()->index();
                $table->dateTime('started_at');
                $table->dateTime('last_seen_at')->index();
                $table->dateTime('ended_at')->nullable();
                $table->string('end_reason', 30)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('fim_sessions');
    }
};