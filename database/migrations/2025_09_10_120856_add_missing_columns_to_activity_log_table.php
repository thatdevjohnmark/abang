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
        Schema::table('activity_log', function (Blueprint $table) {
            // Add missing columns required by Spatie Laravel Activity Log
            $table->string('event')->nullable()->after('description');
            $table->uuid('batch_uuid')->nullable()->after('causer_type');
            
            // Add indexes for better performance
            $table->index(['subject_type', 'subject_id']);
            $table->index(['causer_type', 'causer_id']);
            $table->index('event');
            $table->index('batch_uuid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_log', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex(['subject_type', 'subject_id']);
            $table->dropIndex(['causer_type', 'causer_id']);
            $table->dropIndex(['event']);
            $table->dropIndex(['batch_uuid']);
            
            // Drop columns
            $table->dropColumn(['event', 'batch_uuid']);
        });
    }
};
