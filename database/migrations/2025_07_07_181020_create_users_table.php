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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->uuid('external_id')->unique()->after('id');
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('profile_image')->nullable();
            $table->string('phone')->nullable();
            $table->enum('user_type', ['driver', 'passenger', 'operator', 'superadmin']);
            $table->enum('status', ['active', 'inactive', 'banned', 'pending'])->default('active');
            $table->string('emergency_contact')->nullable();
            $table->text('address')->nullable();
            
            $table->rememberToken();
            $table->timestamps();
            
            // Note: Foreign key constraint for role_id will be added after roles table is created
            
            // Indexes for performance
            $table->index(['user_type', 'status']);
            $table->index('email');
            $table->index('status');
            $table->index('user_type');
            $table->index('external_id'); // For fast API lookups
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
