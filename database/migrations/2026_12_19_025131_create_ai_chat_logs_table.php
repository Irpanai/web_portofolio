<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ai_chat_logs')) {
            Schema::create('ai_chat_logs', function (Blueprint $table) {
                $table->id();
                $table->string('visitor_hash', 64)->nullable()->index();
                $table->text('user_message');
                $table->text('bot_reply');
                $table->string('lang', 8)->default('id');
                $table->string('source', 16)->default('local');
                $table->unsignedInteger('response_ms')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_chat_logs');
    }
};
