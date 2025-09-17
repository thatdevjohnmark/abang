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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->uuid('external_id')->unique()->after('id');
            $table->unsignedBigInteger('passenger_id');
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->unsignedBigInteger('route_id');
            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->decimal('pickup_latitude', 10, 8);
            $table->decimal('pickup_longitude', 11, 8);
            $table->decimal('dropoff_latitude', 10, 8);
            $table->decimal('dropoff_longitude', 11, 8);
            $table->string('pickup_address')->nullable();
            $table->string('dropoff_address')->nullable();
            $table->enum('status', ['pending', 'accepted', 'in_progress', 'completed', 'cancelled', 'no_show'])->default('pending');
            $table->decimal('fare', 8, 2)->nullable();
            $table->decimal('distance', 8, 2)->nullable(); // Distance in kilometers
            $table->integer('estimated_duration')->nullable(); // Duration in minutes
            $table->timestamp('eta')->nullable();
            $table->timestamp('actual_pickup_time')->nullable();
            $table->timestamp('actual_dropoff_time')->nullable();
            $table->integer('passengers_on_board')->default(1);
            $table->text('special_instructions')->nullable();
            $table->decimal('driver_rating', 2, 1)->nullable(); // Rating given by passenger
            $table->decimal('passenger_rating', 2, 1)->nullable(); // Rating given by driver
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('passenger_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('driver_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('route_id')->references('id')->on('routes')->onDelete('cascade');
            $table->foreign('vehicle_id')->references('id')->on('driver_vehicles')->onDelete('set null');
            
            // Indexes for performance
            $table->index(['status', 'created_at']);
            $table->index(['passenger_id', 'status']);
            $table->index(['driver_id', 'status']);
            $table->index(['route_id', 'status']);
            $table->index('created_at');
            $table->index('eta');
            $table->index('external_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
