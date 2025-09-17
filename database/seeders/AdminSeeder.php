<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\AdminData;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the Operator role (Admin uses operator role for now)
        $operatorRole = Role::where('name', 'operator')->first();
        
        if (!$operatorRole) {
            $this->command->error('❌ Operator role not found! Please run RolePermissionSeeder first.');
            return;
        }

        // Create Admin users (using operator user_type since we removed admin)
        $admins = [
            [
                'name' => 'System Admin',
                'email' => 'admin@abang.com',
                'password' => Hash::make('admin123'),
                'user_type' => 'operator',
                'status' => 'active',
                'admin_data' => [
                    'admin_permissions' => json_encode([
                        'view_dashboard',
                        'manage_users',
                        'view_all_reservations',
                        'view_reports'
                    ]),
                    'admin_settings' => [
                        'theme' => 'light',
                        'notifications' => true,
                        'dashboard_widgets' => ['users', 'reservations', 'reports']
                    ],
                ]
            ],
            [
                'name' => 'Support Admin',
                'email' => 'support@abang.com',
                'password' => Hash::make('support123'),
                'user_type' => 'operator',
                'status' => 'active',
                'admin_data' => [
                    'admin_permissions' => json_encode([
                        'view_dashboard',
                        'view_all_reservations',
                        'view_reports'
                    ]),
                    'admin_settings' => [
                        'theme' => 'light',
                        'notifications' => true,
                        'dashboard_widgets' => ['reservations', 'reports']
                    ],
                ]
            ]
        ];

        foreach ($admins as $adminData) {
            // Extract admin data
            $adminDataContent = $adminData['admin_data'];
            unset($adminData['admin_data']);
            
            // Create the user
            $admin = User::updateOrCreate(
                ['email' => $adminData['email']],
                $adminData
            );

            // Create admin data
            AdminData::updateOrCreate(
                ['user_id' => $admin->id],
                $adminDataContent
            );
        }

        $this->command->info('✅ Admin users created successfully!');
        $this->command->info('📧 admin@abang.com / admin123');
        $this->command->info('📧 support@abang.com / support123');
    }
}