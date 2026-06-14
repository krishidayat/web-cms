<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table("episodes", function (Blueprint $table) {
            $table->foreignId("studio_id")->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table("episodes", function (Blueprint $table) {
            $table->dropForeign(["studio_id"]);
            $table->dropColumn("studio_id");
        });
    }
};
