<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles using Spatie structure with updateOrCreate
        $roleNames = ['superadmin', 'operator', 'driver', 'passenger'];
        
        foreach ($roleNames as $roleName) {
            \Spatie\Permission\Models\Role::updateOrCreate(
                ['name' => $roleName, 'guard_name' => 'web'],
                ['name' => $roleName, 'guard_name' => 'web']
            );
        }

        // Create permissions using Spatie structure with updateOrCreate
        $permissionNames = [
            // System permissions
            'system_access', 'view_dashboard',
            
            // User management
            'manage_users', 'manage_drivers', 'manage_operators',
            
            // Reservation management
            'view_all_reservations', 'view_operator_reservations', 'view_own_reservations',
            
            // Reports
            'view_reports', 'operator_reports',
            
            // System settings
            'system_settings',
            
            // Operator specific
            'manage_operator_drivers', 'manage_vehicles', 'manage_routes',
            
            // Driver specific
            'update_location', 'accept_reservations', 'update_profile', 'view_earnings', 'manage_vehicle',
            
            // Passenger specific
            'book_rides', 'cancel_reservations', 'view_ride_history', 'rate_drivers',
        ];

        foreach ($permissionNames as $permissionName) {
            \Spatie\Permission\Models\Permission::updateOrCreate(
                ['name' => $permissionName, 'guard_name' => 'web'],
                ['name' => $permissionName, 'guard_name' => 'web']
            );
        }

        // --- FIX: Give Superadmin ALL permissions ---
        $superadminRole = \Spatie\Permission\Models\Role::findByName('superadmin');
        $allPermissions = \Spatie\Permission\Models\Permission::all();
        $superadminRole->syncPermissions($allPermissions);

        // --- Assign permissions to OTHER roles ---
        $operatorRole = \Spatie\Permission\Models\Role::findByName('operator');
        $operatorRole->givePermissionTo([
            'system_access', 'view_dashboard', 'manage_operator_drivers', 
            'manage_vehicles', 'manage_routes', 'view_operator_reservations', 'operator_reports'
        ]);
        
        $driverRole = \Spatie\Permission\Models\Role::findByName('driver');
        $driverRole->givePermissionTo([
            'system_access', 'view_dashboard', 'update_location', 
            'accept_reservations', 'view_own_reservations', 'update_profile', 
            'view_earnings', 'manage_vehicle'
        ]);

        $passengerRole = \Spatie\Permission\Models\Role::findByName('passenger');
        $passengerRole->givePermissionTo([
            'system_access', 'view_dashboard', 'book_rides', 'cancel_reservations', 
            'view_ride_history', 'rate_drivers', 'update_profile'
        ]);

        $this->command->info('✅ Role-based permission system created successfully!');
        $this->command->info('📊 Created roles: Superadmin, Operator, Driver, Passenger');
        $this->command->info('🔐 All permissions assigned to appropriate roles');
    }
}