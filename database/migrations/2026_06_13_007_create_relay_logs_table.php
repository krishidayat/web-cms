<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('relay_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_station_id')->constrained('stations')->cascadeOnDelete();
            $table->foreignId('target_station_id')->constrained('stations')->cascadeOnDelete();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->enum('status', ['scheduled', 'active', 'completed', 'failed'])->default('scheduled');
            $table->text('error_message')->nullable();
            $table->integer('listener_peak')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('relay_logs');
    }
};
