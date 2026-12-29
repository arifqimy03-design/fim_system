<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('windows_events')) {
            Schema::create('windows_events', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('record_id');
                $table->dateTime('event_time', 3)->index();
                $table->string('windows_account', 100)->index();
                $table->string('windows_sid', 100);
                $table->string('logon_id', 30);
                $table->string('process_name', 500)->nullable();
                $table->string('object_name', 1000);
                $table->unsignedInteger('access_mask');
                $table->string('operation', 10);

                $table->unique(['record_id', 'event_time']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('windows_events');
    }
};