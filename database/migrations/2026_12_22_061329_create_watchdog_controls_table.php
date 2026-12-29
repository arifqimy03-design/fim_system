<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('watchdog_controls', function (Blueprint $table) {
            $table->id();
            $table->string('service_key', 64)->unique()->default('global');
            $table->string('status', 32)->default('STOPPED'); // STARTING, RUNNING, STOPPING, STOPPED, ERROR
            $table->unsignedInteger('pid')->nullable();
            $table->string('process_identity', 255)->nullable();
            $table->unsignedBigInteger('changed_by')->nullable();
            $table->timestamp('changed_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('last_heartbeat_at')->nullable();
            $table->text('last_error')->nullable();
            $table->boolean('resume_verify_pending')->default(false);
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('watchdog_controls');
    }
};
