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
        Schema::create('ride_tracking', function (Blueprint $table) {
            $table->id();
            $table->uuid('external_id')->unique()->after('id');
            $table->unsignedBigInteger('reservation_id');
            $table->unsignedBigInteger('driver_id');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->decimal('speed', 5, 2)->nullable(); // km/h
            $table->integer('heading')->nullable(); // direction in degrees (0-360)
            $table->timestamp('recorded_at');
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('reservation_id')->references('id')->on('reservations')->onDelete('cascade');
            $table->foreign('driver_id')->references('id')->on('users')->onDelete('cascade');
            
            // Indexes for faster queries
            $table->index('reservation_id');
            $table->index('driver_id');
            $table->index('recorded_at');
            $table->index('external_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ride_tracking');
    }
};
