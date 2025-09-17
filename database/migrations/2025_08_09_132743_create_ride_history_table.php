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
        Schema::create('ride_history', function (Blueprint $table) {
            $table->id();
            $table->uuid('external_id')->unique()->after('id');
            $table->unsignedBigInteger('reservation_id');
            $table->unsignedBigInteger('passenger_id');
            $table->unsignedBigInteger('driver_id');
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
            $table->integer('total_duration')->nullable(); // in minutes
            $table->decimal('total_distance', 8, 2)->nullable(); // in km
            $table->decimal('final_fare', 8, 2);
            $table->integer('rating_by_passenger')->nullable(); // 1-5 stars
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('reservation_id')->references('id')->on('reservations')->onDelete('cascade');
            $table->foreign('passenger_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('driver_id')->references('id')->on('users')->onDelete('cascade');
            
            // Indexes for faster queries
            $table->index('reservation_id');
            $table->index('passenger_id');
            $table->index('driver_id');
            $table->index('started_at');
            $table->index('external_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ride_history');
    }
};
