<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitored_files', function (Blueprint $table) {
            $table->id();
            $table->string('target_path')->unique();
            $table->string('target_type')->default('file'); // 'file' or 'folder'
            $table->string('sha3_256', 128)->nullable();
            $table->string('yara_status')->default('PENDING'); // CLEAN, MATCH, ERROR, PENDING
            $table->string('monitor_status')->default('PENDING_REGISTRATION'); // REGISTERED, MONITORING, DRIFT, SERVICE_DOWN
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitored_files');
    }
};