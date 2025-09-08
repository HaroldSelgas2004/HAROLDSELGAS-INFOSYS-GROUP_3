<?php use Illuminate\Database\Migrations\Migration;
 use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
 return new class extends Migration {
    public function up() {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('student');
            }
            if (!Schema::hasColumn('users', 'school_id')) {
                $table->string('school_id')->nullable();
            }
            if (!Schema::hasColumn('users', 'valid_id')) {
                $table->string('valid_id', 55)->nullable();
            }
        });
    }

    public function down() {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'school_id', 'valid_id']);
        });
    }
};
