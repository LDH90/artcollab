<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->string('role')->default('user'); // 'user', 'assistant', 'system'
            $table->text('message');
            $table->string('language')->default('en'); // Language code
            $table->enum('status', ['pending', 'sent', 'escalated'])->default('sent');
            $table->string('escalation_reason')->nullable();
            $table->boolean('is_quick_reply')->default(false);
            $table->json('metadata')->nullable(); // Store any additional data
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
