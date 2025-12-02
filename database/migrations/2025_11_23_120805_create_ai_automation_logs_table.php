<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ai_automation_logs', function (Blueprint $table) {
            $table->id();

            $table->string('automation_type'); // rent_reminder, payment_followup, maintenance_response, general_inquiry

            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('triggered_by')->nullable()->constrained('users')->nullOnDelete();

            $table->longText('input_data')->nullable();
            $table->longText('ai_response')->nullable();

            $table->string('status')->default('pending'); // pending, completed, failed
            $table->timestamp('executed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_automation_logs');
    }
};
