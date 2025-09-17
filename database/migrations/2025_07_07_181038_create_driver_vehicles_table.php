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
        Schema::create('driver_vehicles', function (Blueprint $table) {
            $table->id();
            $table->uuid('external_id')->unique()->after('id');
            $table->unsignedBigInteger('driver_id')->nullable(); // Made nullable for flexibility
            $table->unsignedBigInteger('operator_id')->nullable(); // Operator who owns the vehicle
            $table->enum('vehicle_type', ['Modern Jeepney', 'Bus', 'Van'])->default('Modern Jeepney');
            $table->string('plate_number')->unique();
            $table->string('model')->nullable();
            $table->string('color')->nullable();
            $table->integer('capacity')->default(20); // Default jeepney capacity
            $table->enum('status', ['active', 'inactive', 'maintenance', 'available', 'in_use'])->default('active');
            $table->json('features')->nullable(); // Vehicle features like AC, WiFi, etc.
            $table->date('registration_date')->nullable();
            $table->date('insurance_expiry')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('driver_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('operator_id')->references('id')->on('users')->onDelete('set null');
            
            // Indexes for performance
            $table->index(['driver_id', 'status']);
            $table->index(['operator_id', 'status']);
            $table->index('plate_number');
            $table->index('status');
            $table->index('vehicle_type');
            $table->index('external_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_vehicles');
    }
};
