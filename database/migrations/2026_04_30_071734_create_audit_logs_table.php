<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Change from Schema::table to Schema::create
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('event_type'); // HEALED, GRANTED, CRITICAL
            $table->text('details');      // Description of the event
            $table->string('file_path');  
            $table->string('user_responsible')->nullable(); // Matches your phpMyAdmin
            
            // FIM Forensic Columns
            $table->string('classification')->default('Normal'); 
            $table->string('hash_prev')->nullable();
            $table->string('hash_new')->nullable();
            $table->string('archive_id')->nullable();
            
            $table->timestamp('timestamp')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};