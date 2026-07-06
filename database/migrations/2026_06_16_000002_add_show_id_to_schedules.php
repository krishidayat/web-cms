<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->foreignId('show_id')->nullable()->after('id')
                ->constrained()->nullOnDelete();
            $table->string('url')->nullable()->after('description')
                ->comment('relay/webstream URL override');
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropForeign(['show_id']);
            $table->dropColumn(['show_id', 'url']);
        });
    }
};
