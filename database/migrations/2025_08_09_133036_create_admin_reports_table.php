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
        Schema::create('admin_reports', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedBigInteger('generated_by');
            $table->json('data');
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreign('generated_by')->references('id')->on('admins')->onDelete('cascade');
            
            // Indexes for faster queries
            $table->index('generated_by');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_reports');
    }
};
