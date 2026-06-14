<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stations', function (Blueprint $table) {
            $table->boolean('is_relay_source')->default(false)->after('stream_mode');
            $table->enum('relay_day', ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'])->nullable()->after('is_relay_source');
            $table->time('relay_time')->nullable()->after('relay_day');
            $table->integer('relay_duration')->nullable()->comment('in minutes')->after('relay_time');
            $table->string('timezone', 50)->default('Asia/Jakarta')->after('relay_duration');
        });
    }

    public function down(): void
    {
        Schema::table('stations', function (Blueprint $table) {
            $table->dropColumn(['is_relay_source', 'relay_day', 'relay_time', 'relay_duration', 'timezone']);
        });
    }
};
