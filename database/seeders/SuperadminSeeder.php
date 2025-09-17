<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use App\Models\AdminData;

class SuperadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the Superadmin role
        $superadminRole = Role::where('name', 'superadmin')->first();
        
        if (!$superadminRole) {
            $this->command->error('❌ Superadmin role not found! Please run RolePermissionSeeder first.');
            return;
        }

        // Create Superadmin users
        $superadmins = [
            [
                'name' => 'System Superadmin',
                'email' => 'superadmin@abang.com',
                'password' => Hash::make('password123'),
                'user_type' => 'superadmin',
                'status' => 'active',
                'admin_data' => [
                    'admin_permissions' => json_encode(['*']), // All permissions
                    'admin_settings' => [
                        'theme' => 'dark',
                        'notifications' => true,
                        'dashboard_widgets' => ['users', 'reservations', 'revenue', 'vehicles']
                    ],
                ]
            ],
            [
                'name' => 'John Mark - Superadmin',
                'email' => 'johnmark@abang.com',
                'password' => Hash::make('admin123'),
                'user_type' => 'superadmin',
                'status' => 'active',
                'admin_data' => [
                    'admin_permissions' => json_encode(['*']),
                    'admin_settings' => [
                        'theme' => 'light',
                        'notifications' => true,
                        'dashboard_widgets' => ['users', 'reservations', 'revenue', 'vehicles', 'reports']
                    ],
                ]
            ]
        ];

        foreach ($superadmins as $superadminData) {
            // Extract admin data
            $adminData = $superadminData['admin_data'];
            unset($superadminData['admin_data']);
            
            // Create the user
            $superadmin = User::updateOrCreate(
                ['email' => $superadminData['email']],
                $superadminData
            );

            // Create admin data
            AdminData::updateOrCreate(
                ['user_id' => $superadmin->id],
                $adminData
            );

            // --- THIS IS THE MISSING LINE ---
            $superadmin->assignRole($superadminRole);
        }

        $this->command->info('✅ Superadmin users created successfully!');
        $this->command->info('📧 superadmin@abang.com / password123');
        $this->command->info('📧 johnmark@abang.com / admin123');
    }
}
