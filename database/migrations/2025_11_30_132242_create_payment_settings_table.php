<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();

            // Which landlord this belongs to (User with role=landlord)
            $table->foreignId('landlord_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // GCash
            $table->string('gcash_number')->nullable();
            $table->string('gcash_qr_path')->nullable(); // storage path

            // Maya
            $table->string('maya_number')->nullable();
            $table->string('maya_qr_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_settings');
    }
};
