<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('communities', function (Blueprint $table) {
            $table->string('pic_name', 100)->nullable()->after('description');
            $table->string('region', 100)->nullable()->after('pic_name');
            $table->string('city', 100)->nullable()->after('region');
            $table->text('vision')->nullable()->after('city');
            $table->text('mission')->nullable()->after('vision');
            $table->string('partner_web', 255)->nullable()->after('mission');
            $table->string('partner_radio', 255)->nullable();
            $table->string('partner_spotify', 255)->nullable();
            $table->string('partner_youtube', 255)->nullable();
            $table->string('partner_local', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('communities', function (Blueprint $table) {
            $table->dropColumn(['pic_name', 'region', 'city', 'vision', 'mission',
                'partner_web', 'partner_radio', 'partner_spotify', 'partner_youtube', 'partner_local']);
        });
    }
};
