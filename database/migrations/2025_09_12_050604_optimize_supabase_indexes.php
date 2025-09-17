<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Helper function to check if index exists
        $indexExists = function($table, $indexName) {
            try {
                $indexes = DB::select("SELECT indexname FROM pg_indexes WHERE tablename = ? AND indexname = ?", [$table, $indexName]);
                return count($indexes) > 0;
            } catch (\Exception $e) {
                return false;
            }
        };

        // Users table indexes for Supabase (only if they don't exist)
        if (!$indexExists('users', 'idx_users_type_status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index(['user_type', 'status'], 'idx_users_type_status');
            });
        }

        if (!$indexExists('users', 'idx_users_phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index(['phone'], 'idx_users_phone');
            });
        }

        if (!$indexExists('users', 'idx_users_created')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index(['created_at'], 'idx_users_created');
            });
        }

        // User locations indexes
        if (!$indexExists('user_locations', 'idx_locations_user_updated')) {
            Schema::table('user_locations', function (Blueprint $table) {
                $table->index(['user_id', 'updated_at'], 'idx_locations_user_updated');
            });
        }

        if (!$indexExists('user_locations', 'idx_locations_coords')) {
            Schema::table('user_locations', function (Blueprint $table) {
                $table->index(['latitude', 'longitude'], 'idx_locations_coords');
            });
        }

        if (!$indexExists('user_locations', 'idx_locations_updated')) {
            Schema::table('user_locations', function (Blueprint $table) {
                $table->index(['updated_at'], 'idx_locations_updated');
            });
        }

        // Driver profiles indexes
        if (!$indexExists('driver_profiles', 'idx_driver_profiles_online')) {
            Schema::table('driver_profiles', function (Blueprint $table) {
                $table->index(['is_online'], 'idx_driver_profiles_online');
            });
        }

        if (!$indexExists('driver_profiles', 'idx_driver_profiles_user')) {
            Schema::table('driver_profiles', function (Blueprint $table) {
                $table->index(['user_id'], 'idx_driver_profiles_user');
            });
        }

        if (!$indexExists('driver_profiles', 'idx_driver_profiles_operator_online')) {
            Schema::table('driver_profiles', function (Blueprint $table) {
                $table->index(['operator_id', 'is_online'], 'idx_driver_profiles_operator_online');
            });
        }

        // Driver vehicles indexes
        if (!$indexExists('driver_vehicles', 'idx_vehicles_driver')) {
            Schema::table('driver_vehicles', function (Blueprint $table) {
                $table->index(['driver_id'], 'idx_vehicles_driver');
            });
        }

        if (!$indexExists('driver_vehicles', 'idx_vehicles_operator')) {
            Schema::table('driver_vehicles', function (Blueprint $table) {
                $table->index(['operator_id'], 'idx_vehicles_operator');
            });
        }

        if (!$indexExists('driver_vehicles', 'idx_vehicles_status')) {
            Schema::table('driver_vehicles', function (Blueprint $table) {
                $table->index(['status'], 'idx_vehicles_status');
            });
        }

        if (!$indexExists('driver_vehicles', 'idx_vehicles_type')) {
            Schema::table('driver_vehicles', function (Blueprint $table) {
                $table->index(['vehicle_type'], 'idx_vehicles_type');
            });
        }

        // Routes indexes
        if (!$indexExists('routes', 'idx_routes_status')) {
            Schema::table('routes', function (Blueprint $table) {
                $table->index(['status'], 'idx_routes_status');
            });
        }

        if (!$indexExists('routes', 'idx_routes_created')) {
            Schema::table('routes', function (Blueprint $table) {
                $table->index(['created_at'], 'idx_routes_created');
            });
        }

        // Activity logs indexes (for audit trails)
        if (!$indexExists('activity_log', 'idx_activity_subject')) {
            Schema::table('activity_log', function (Blueprint $table) {
                $table->index(['subject_type', 'subject_id'], 'idx_activity_subject');
            });
        }

        if (!$indexExists('activity_log', 'idx_activity_causer')) {
            Schema::table('activity_log', function (Blueprint $table) {
                $table->index(['causer_type', 'causer_id'], 'idx_activity_causer');
            });
        }

        if (!$indexExists('activity_log', 'idx_activity_created')) {
            Schema::table('activity_log', function (Blueprint $table) {
                $table->index(['created_at'], 'idx_activity_created');
            });
        }
    }

    public function down(): void
    {
        // Drop indexes
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_type_status');
            $table->dropIndex('idx_users_email');
            $table->dropIndex('idx_users_phone');
            $table->dropIndex('idx_users_created');
        });

        Schema::table('user_locations', function (Blueprint $table) {
            $table->dropIndex('idx_locations_user_updated');
            $table->dropIndex('idx_locations_coords');
            $table->dropIndex('idx_locations_updated');
        });

        Schema::table('driver_profiles', function (Blueprint $table) {
            $table->dropIndex('idx_driver_profiles_operator');
            $table->dropIndex('idx_driver_profiles_online');
            $table->dropIndex('idx_driver_profiles_user');
            $table->dropIndex('idx_driver_profiles_operator_online');
        });

        Schema::table('driver_vehicles', function (Blueprint $table) {
            $table->dropIndex('idx_vehicles_driver');
            $table->dropIndex('idx_vehicles_operator');
            $table->dropIndex('idx_vehicles_status');
            $table->dropIndex('idx_vehicles_type');
        });

        Schema::table('routes', function (Blueprint $table) {
            $table->dropIndex('idx_routes_status');
            $table->dropIndex('idx_routes_created');
        });

        Schema::table('activity_log', function (Blueprint $table) {
            $table->dropIndex('idx_activity_subject');
            $table->dropIndex('idx_activity_causer');
            $table->dropIndex('idx_activity_created');
        });
    }
};