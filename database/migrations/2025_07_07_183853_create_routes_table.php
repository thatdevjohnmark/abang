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
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->uuid('external_id')->unique()->after('id');
            $table->string('name');
            $table->unsignedBigInteger('origin_location_id');
            $table->unsignedBigInteger('destination_location_id');
            $table->decimal('fare_amount', 8, 2)->default(50.00);
            $table->decimal('distance_km', 8, 2)->nullable(); // Distance in kilometers
            $table->integer('estimated_time_min')->nullable(); // Duration in minutes
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active');
            $table->json('waypoints')->nullable(); // Route waypoints for navigation
            $table->text('description')->nullable();
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('origin_location_id')->references('id')->on('locations')->onDelete('cascade');
            $table->foreign('destination_location_id')->references('id')->on('locations')->onDelete('cascade');
            
            // Indexes for performance
            $table->index(['status', 'created_at']);
            $table->index('name');
            $table->index('status');
            $table->index('external_id');
            $table->index('origin_location_id');
            $table->index('destination_location_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
