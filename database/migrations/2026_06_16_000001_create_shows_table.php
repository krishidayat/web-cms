<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('host')->nullable();
            $table->string('color', 7)->default('#3B82F6');
            $table->string('type', 20)->default('playlist')
                ->comment('playlist, live, recorded, relay');
            $table->string('genre')->nullable();
            $table->boolean('auto_playlist')->default(false);
            $table->string('url')->nullable()->comment('webstream/relay URL');
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shows');
    }
};
