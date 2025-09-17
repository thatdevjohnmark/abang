<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use App\Models\AdminData;

class OperatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the Operator role
        $operatorRole = Role::where('name', 'operator')->first();
        
        if (!$operatorRole) {
            $this->command->error('❌ Operator role not found! Please run RolePermissionSeeder first.');
            return;
        }

        // Create Operator users
        $operators = [
            [
                'name' => 'Jeepney Operator 1',
                'email' => 'operator1@abang.com',
                'password' => Hash::make('operator123'),
                'user_type' => 'operator',
                'status' => 'active',
                'admin_data' => [
                    'admin_permissions' => json_encode([
                        'manage_operator_drivers',
                        'manage_vehicles',
                        'manage_routes',
                        'view_operator_reservations',
                        'operator_reports'
                    ]),
                    'admin_settings' => [
                        'theme' => 'light',
                        'notifications' => true,
                        'dashboard_widgets' => ['drivers', 'vehicles', 'reservations', 'revenue']
                    ],
                ]
            ],
            [
                'name' => 'Bus Operator 2',
                'email' => 'operator2@abang.com',
                'password' => Hash::make('operator123'),
                'user_type' => 'operator',
                'status' => 'active',
                'admin_data' => [
                    'admin_permissions' => json_encode([
                        'manage_operator_drivers',
                        'manage_vehicles',
                        'manage_routes',
                        'view_operator_reservations',
                        'operator_reports'
                    ]),
                    'admin_settings' => [
                        'theme' => 'dark',
                        'notifications' => true,
                        'dashboard_widgets' => ['drivers', 'vehicles', 'reservations']
                    ],
                ]
            ],
            [
                'name' => 'Van Operator 3',
                'email' => 'operator3@abang.com',
                'password' => Hash::make('operator123'),
                'user_type' => 'operator',
                'status' => 'active',
                'admin_data' => [
                    'admin_permissions' => json_encode([
                        'manage_operator_drivers',
                        'manage_vehicles',
                        'manage_routes',
                        'view_operator_reservations',
                        'operator_reports'
                    ]),
                    'admin_settings' => [
                        'theme' => 'light',
                        'notifications' => false,
                        'dashboard_widgets' => ['drivers', 'vehicles']
                    ],
                ]
            ]
        ];

        foreach ($operators as $operatorData) {
            // Extract admin data
            $adminData = $operatorData['admin_data'];
            unset($operatorData['admin_data']);
            
            // Create the user
            $operator = User::updateOrCreate(
                ['email' => $operatorData['email']],
                $operatorData
            );

            // Create admin data
            AdminData::updateOrCreate(
                ['user_id' => $operator->id],
                $adminData
            );

            // --- CRITICAL: Assign the operator role ---
            $operator->assignRole($operatorRole);
        }

        $this->command->info('✅ Operator users created successfully!');
        $this->command->info('📧 operator1@abang.com / operator123');
        $this->command->info('📧 operator2@abang.com / operator123');
        $this->command->info('📧 operator3@abang.com / operator123');
    }
}
