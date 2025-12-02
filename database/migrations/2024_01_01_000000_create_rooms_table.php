<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number')->unique();
            $table->enum('type', ['Solo', 'Duo', 'Squad']);
            $table->integer('floor');
            $table->integer('capacity');
            $table->integer('occupied')->default(0);
            $table->decimal('rent', 10, 2);
            $table->enum('status', ['Available', 'Occupied', 'Maintenance'])->default('Available');
            $table->text('description')->nullable();
            $table->text('amenities')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
