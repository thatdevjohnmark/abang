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
        // Add missing columns to users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('emergency_contact')->nullable()->after('phone');
            $table->text('address')->nullable()->after('emergency_contact');
        });

        // Add missing columns to driver_vehicles table
        Schema::table('driver_vehicles', function (Blueprint $table) {
            $table->string('model')->nullable()->after('capacity');
            $table->string('color')->nullable()->after('model');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove columns from driver_vehicles table
        Schema::table('driver_vehicles', function (Blueprint $table) {
            $table->dropColumn(['model', 'color']);
        });

        // Remove columns from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['emergency_contact', 'address']);
        });
    }
};
