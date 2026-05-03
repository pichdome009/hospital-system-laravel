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
    Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'doctor', 'patient'])
                ->default('patient')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->string('specialty')->nullable()->after('phone'); // doctor
            $table->date('dob')->nullable()->after('specialty');     // patient
            $table->string('avatar')->nullable()->after('dob');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'specialty', 'dob', 'avatar']);
        });
    }
};
