<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            // The two participants in the conversation
            $table->foreignId('user1_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('user2_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Last message info
            $table->unsignedBigInteger('last_message_id')->nullable();
            $table->timestamp('last_message_at')->nullable();

            // Per-user unread counters
            $table->unsignedInteger('unread_count_user1')->default(0);
            $table->unsignedInteger('unread_count_user2')->default(0);

            $table->timestamps();

            $table->index(['user1_id', 'user2_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
