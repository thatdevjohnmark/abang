<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'view_dashboard',
            'manage_users',
            'manage_operators',
            'manage_drivers',
            'manage_vehicles',
            'manage_routes',
            'view_reports',
            'manage_operator_drivers',
            'operator_reports',
            'system_settings',
            'manage_account'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Superadmin role
        $superadminRole = Role::firstOrCreate(['name' => 'superadmin']);
        
        // Assign all permissions to superadmin role
        $superadminRole->syncPermissions($permissions);

        // Assign superadmin role to all superadmin users
        $superadminUsers = User::where('user_type', 'superadmin')->get();
        foreach ($superadminUsers as $user) {
            $user->assignRole('superadmin');
        }

        // Create Operator role with limited permissions
        $operatorRole = Role::firstOrCreate(['name' => 'operator']);
        $operatorPermissions = [
            'view_dashboard',
            'manage_operator_drivers',
            'operator_reports',
            'manage_account'
        ];
        $operatorRole->syncPermissions($operatorPermissions);

        // Assign operator role to all operator users
        $operatorUsers = User::where('user_type', 'operator')->get();
        foreach ($operatorUsers as $user) {
            $user->assignRole('operator');
        }

        echo "✅ Permissions and roles created successfully!\n";
        echo "✅ Superadmin role assigned to " . $superadminUsers->count() . " users\n";
        echo "✅ Operator role assigned to " . $operatorUsers->count() . " users\n";
    }
}
