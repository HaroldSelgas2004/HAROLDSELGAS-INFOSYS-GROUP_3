<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_notifications', function (Blueprint $table) {
            $table->id();

            // Who should see this notification (landlord user id)
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('event_type')->nullable();   // e.g. 'message_received'
            $table->string('icon')->nullable();         // e.g. 'chat', 'maintenance'
            $table->string('title');                    // short title
            $table->text('details')->nullable();        // message/body
            $table->string('url')->nullable();          // where to go when clicked

            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_notifications');
    }
};
