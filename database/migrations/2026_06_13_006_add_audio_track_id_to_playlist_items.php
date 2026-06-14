<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('playlist_items', function (Blueprint $table) {
            $table->foreignId('audio_track_id')->nullable()->after('playlist_id')->constrained()->nullOnDelete();
            $table->decimal('fade_in', 5, 1)->default(0)->after('cover_url')->comment('fade in seconds');
            $table->decimal('fade_out', 5, 1)->default(0)->after('fade_in')->comment('fade out seconds');
            $table->decimal('cue_in', 8, 1)->nullable()->after('fade_out')->comment('start offset in seconds');
            $table->decimal('cue_out', 8, 1)->nullable()->after('cue_in')->comment('end offset in seconds');
        });
    }

    public function down(): void
    {
        Schema::table('playlist_items', function (Blueprint $table) {
            $table->dropForeign(['audio_track_id']);
            $table->dropColumn(['audio_track_id', 'fade_in', 'fade_out', 'cue_in', 'cue_out']);
        });
    }
};
