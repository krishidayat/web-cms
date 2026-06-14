<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audio_tracks', function (Blueprint $table) {
            $table->foreignId('station_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->string('album', 255)->nullable()->after('artist');
            $table->string('genre', 100)->nullable()->after('album');
            $table->integer('track_number')->nullable()->after('genre');
            $table->year('year')->nullable()->after('track_number');
            $table->bigInteger('file_size')->nullable()->after('file_path');
            $table->string('mime_type', 50)->nullable()->after('file_size');
            $table->integer('bitrate')->nullable()->after('mime_type');
            $table->integer('sample_rate')->nullable()->after('bitrate');
            $table->integer('channels')->nullable()->after('sample_rate');
            $table->string('cover_art_path', 500)->nullable()->after('channels');
            $table->string('composer', 255)->nullable()->after('cover_art_path');
            $table->decimal('bpm', 5, 1)->nullable()->after('composer');
            $table->text('lyrics')->nullable()->after('bpm');
            $table->json('tags')->nullable()->after('lyrics');
            $table->string('license', 50)->default('royalty_free')->after('tags');
            $table->integer('play_count')->default(0)->after('license');
            $table->timestamp('last_played_at')->nullable()->after('play_count');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('audio_tracks', function (Blueprint $table) {
            $table->dropForeign(['station_id']);
            $table->dropColumn([
                'station_id', 'album', 'genre', 'track_number', 'year',
                'file_size', 'mime_type', 'bitrate', 'sample_rate', 'channels',
                'cover_art_path', 'composer', 'bpm', 'lyrics', 'tags',
                'license', 'play_count', 'last_played_at', 'deleted_at',
            ]);
        });
    }
};
