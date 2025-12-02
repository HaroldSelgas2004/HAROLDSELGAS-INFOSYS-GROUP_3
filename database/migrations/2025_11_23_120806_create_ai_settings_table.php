<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_settings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Feature toggles
            $table->boolean('auto_reply_enabled')->default(false);
            $table->boolean('rent_reminders_enabled')->default(true);
            $table->boolean('payment_followups_enabled')->default(true);
            $table->boolean('maintenance_auto_response')->default(true);

            // Reminder configuration
            $table->unsignedTinyInteger('reminder_days_before')->default(3);
            $table->time('preferred_reminder_time')->default('09:00:00');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_settings');
    }
};
