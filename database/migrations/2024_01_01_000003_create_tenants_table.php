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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();

            // Tenant user account
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // Landlord user account (matches payment_settings.landlord_id)
            $table->foreignId('landlord_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Assigned room
            $table->foreignId('room_id')
                ->nullable()
                ->constrained()
                ->onDelete('set null');

            $table->date('move_in_date')->nullable();
            $table->date('move_out_date')->nullable();

            $table->decimal('monthly_rent', 10, 2);
            $table->enum('payment_status', ['Paid', 'Pending', 'Overdue'])->default('Pending');

            $table->text('emergency_contact')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
