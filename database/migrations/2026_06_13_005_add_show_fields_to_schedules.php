<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->text('description')->nullable()->after('name');
            $table->foreignId('playlist_id')->nullable()->after('d_j_id')->constrained()->nullOnDelete();
            $table->string('show_type', 20)->default('playlist')->after('stream_type')
                ->comment('playlist, live_dj, relay, podcast, automation');
            $table->foreignId('relay_source_station_id')->nullable()->after('show_type')
                ->constrained('stations')->nullOnDelete();
            $table->string('color', 7)->default('#3B82F6')->after('relay_source_station_id');
            $table->date('specific_date')->nullable()->after('color');
            $table->boolean('is_recurring')->default(true)->after('specific_date');
            $table->integer('priority')->default(0)->after('is_recurring');
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropForeign(['playlist_id']);
            $table->dropForeign(['relay_source_station_id']);
            $table->dropColumn([
                'description', 'playlist_id', 'show_type',
                'relay_source_station_id', 'color', 'specific_date',
                'is_recurring', 'priority',
            ]);
        });
    }
};
