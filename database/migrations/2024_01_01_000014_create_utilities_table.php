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
        Schema::create('utilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('utility_type', ['Electricity', 'Water', 'Internet', 'Gas', 'Other']);
            $table->string('month_year'); // e.g., "December 2025"
            $table->decimal('amount', 10, 2);
            $table->decimal('previous_reading', 10, 2)->nullable();
            $table->decimal('current_reading', 10, 2)->nullable();
            $table->decimal('consumption', 10, 2)->nullable();
            $table->date('billing_date');
            $table->date('due_date');
            $table->enum('status', ['Paid', 'Pending', 'Overdue'])->default('Pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilities');
    }
};
