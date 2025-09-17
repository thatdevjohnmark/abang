<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\DriverVehicle;
use App\Models\DriverProfile;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the Driver role
        $driverRole = Role::where('name', 'driver')->first();
        
        if (!$driverRole) {
            $this->command->error('❌ Driver role not found! Please run RolePermissionSeeder first.');
            return;
        }

        // Get operators to assign drivers to
        $operators = User::where('user_type', 'operator')->get();
        
        if ($operators->isEmpty()) {
            $this->command->error('❌ No operators found! Please run OperatorSeeder first.');
            return;
        }

        // Create Driver users
        $drivers = [
            [
                'name' => 'Juan Dela Cruz',
                'email' => 'driver1@abang.com',
                'password' => Hash::make('driver123'),
                'user_type' => 'driver',
                'status' => 'active',
                'phone' => '+63 912 345 6789',
                'emergency_contact' => '+63 912 345 6780',
                'address' => '123 Main Street, Manila',
                'profile_image' => 'profile_images/default_avatar.png',
                'profile_data' => [
                    'operator_id' => $operators->first()->id,
                    'rating' => 4.8,
                    'is_online' => true,
                ]
            ],
            [
                'name' => 'Pedro Santos',
                'email' => 'driver2@abang.com',
                'password' => Hash::make('driver123'),
                'user_type' => 'driver',
                'status' => 'active',
                'phone' => '+63 912 345 6781',
                'emergency_contact' => '+63 912 345 6782',
                'address' => '456 Oak Avenue, Quezon City',
                'profile_image' => 'profile_images/default_avatar.png',
                'profile_data' => [
                    'operator_id' => $operators->first()->id,
                    'rating' => 4.5,
                    'is_online' => false,
                ]
            ],
            [
                'name' => 'Maria Garcia',
                'email' => 'driver3@abang.com',
                'password' => Hash::make('driver123'),
                'user_type' => 'driver',
                'status' => 'active',
                'phone' => '+63 912 345 6783',
                'emergency_contact' => '+63 912 345 6784',
                'address' => '789 Pine Street, Makati',
                'profile_image' => 'profile_images/default_avatar.png',
                'profile_data' => [
                    'operator_id' => $operators->skip(1)->first()->id ?? $operators->first()->id,
                    'rating' => 4.9,
                    'is_online' => true,
                ]
            ],
            [
                'name' => 'Jose Rodriguez',
                'email' => 'driver4@abang.com',
                'password' => Hash::make('driver123'),
                'user_type' => 'driver',
                'status' => 'active',
                'phone' => '+63 912 345 6785',
                'emergency_contact' => '+63 912 345 6786',
                'address' => '321 Elm Street, Taguig',
                'profile_image' => 'profile_images/default_avatar.png',
                'profile_data' => [
                    'operator_id' => $operators->skip(2)->first()->id ?? $operators->first()->id,
                    'rating' => 4.7,
                    'is_online' => false,
                ]
            ],
            [
                'name' => 'Ana Lopez',
                'email' => 'driver5@abang.com',
                'password' => Hash::make('driver123'),
                'user_type' => 'driver',
                'status' => 'active',
                'phone' => '+63 912 345 6787',
                'emergency_contact' => '+63 912 345 6788',
                'address' => '654 Maple Street, Pasig',
                'profile_image' => 'profile_images/default_avatar.png',
                'profile_data' => [
                    'operator_id' => $operators->first()->id,
                    'rating' => 4.6,
                    'is_online' => true,
                ]
            ]
        ];

        foreach ($drivers as $driverData) {
            // Extract profile data
            $profileData = $driverData['profile_data'];
            unset($driverData['profile_data']);
            
            // Create the user
            $driver = User::updateOrCreate(
                ['email' => $driverData['email']],
                $driverData
            );

            // Create driver profile
            DriverProfile::updateOrCreate(
                ['user_id' => $driver->id],
                $profileData
            );

            // Create vehicle for each driver
            DriverVehicle::updateOrCreate(
                ['driver_id' => $driver->id],
                [
                    'operator_id' => $profileData['operator_id'],
                    'vehicle_type' => 'Modern Jeepney',
                    'plate_number' => 'ABC-' . str_pad($driver->id, 3, '0', STR_PAD_LEFT),
                    'model' => 'Sarao Jeepney 2023',
                    'color' => ['Blue', 'Red', 'Green', 'Yellow', 'Orange'][$driver->id % 5],
                    'capacity' => 20,
                    'status' => 'active',
                    'features' => json_encode(['AC', 'WiFi', 'GPS']),
                    'registration_date' => now()->subMonths(6),
                    'insurance_expiry' => now()->addMonths(6),
                ]
            );
        }

        $this->command->info('✅ Driver users created successfully!');
        $this->command->info('📧 driver1@abang.com / driver123');
        $this->command->info('📧 driver2@abang.com / driver123');
        $this->command->info('📧 driver3@abang.com / driver123');
        $this->command->info('📧 driver4@abang.com / driver123');
        $this->command->info('📧 driver5@abang.com / driver123');
        $this->command->info('🚗 Vehicles created for each driver!');
    }
}
