<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('show_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('audio_track_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 20)->default('track')
                ->comment('track, playlist, webstream, podcast');
            $table->integer('position')->default(0);
            $table->string('title');
            $table->string('artist')->nullable();
            $table->integer('duration_seconds')->default(0);
            $table->string('duration_human')->nullable();
            $table->string('webstream_url')->nullable();
            $table->decimal('fade_in', 5, 1)->default(0);
            $table->decimal('fade_out', 5, 1)->default(0);
            $table->decimal('cue_in', 5, 1)->nullable();
            $table->decimal('cue_out', 5, 1)->nullable();
            $table->string('cover_url')->nullable();
            $table->string('icon')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('show_entries');
    }
};
