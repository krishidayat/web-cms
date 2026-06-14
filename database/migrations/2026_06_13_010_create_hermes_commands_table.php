<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hermes_commands', function (Blueprint $table) {
            $table->id();
            $table->string('telegram_user_id', 50)->nullable();
            $table->string('telegram_username', 100)->nullable();
            $table->text('command');
            $table->string('intent', 50)->nullable();
            $table->json('parameters')->nullable();
            $table->enum('status', ['received', 'processing', 'completed', 'failed'])->default('received');
            $table->text('response_text')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hermes_commands');
    }
};
