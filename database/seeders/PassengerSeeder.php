<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\UserSavedLocation;
use App\Models\PassengerProfile;

class PassengerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the Passenger role
        $passengerRole = Role::where('name', 'passenger')->first();
        
        if (!$passengerRole) {
            $this->command->error('❌ Passenger role not found! Please run RolePermissionSeeder first.');
            return;
        }

        // Create Passenger users
        $passengers = [
            [
                'name' => 'Sarah Johnson',
                'email' => 'passenger1@abang.com',
                'password' => Hash::make('passenger123'),
                'user_type' => 'passenger',
                'status' => 'active',
                'phone' => '+63 912 345 6790',
                'emergency_contact' => '+63 912 345 6791',
                'address' => '100 University Avenue, Diliman',
                'profile_data' => [
                    'rating' => 4.9,
                ]
            ],
            [
                'name' => 'Michael Chen',
                'email' => 'passenger2@abang.com',
                'password' => Hash::make('passenger123'),
                'user_type' => 'passenger',
                'status' => 'active',
                'phone' => '+63 912 345 6792',
                'emergency_contact' => '+63 912 345 6793',
                'address' => '200 Business District, BGC',
                'profile_data' => [
                    'rating' => 4.7,
                ]
            ],
            [
                'name' => 'Lisa Martinez',
                'email' => 'passenger3@abang.com',
                'password' => Hash::make('passenger123'),
                'user_type' => 'passenger',
                'status' => 'active',
                'phone' => '+63 912 345 6794',
                'emergency_contact' => '+63 912 345 6795',
                'address' => '300 Shopping Mall, Ortigas',
                'profile_data' => [
                    'rating' => 4.8,
                ]
            ],
            [
                'name' => 'David Kim',
                'email' => 'passenger4@abang.com',
                'password' => Hash::make('passenger123'),
                'user_type' => 'passenger',
                'status' => 'active',
                'phone' => '+63 912 345 6796',
                'emergency_contact' => '+63 912 345 6797',
                'address' => '400 Residential Area, Alabang',
                'profile_data' => [
                    'rating' => 4.6,
                ]
            ],
            [
                'name' => 'Emma Wilson',
                'email' => 'passenger5@abang.com',
                'password' => Hash::make('passenger123'),
                'user_type' => 'passenger',
                'status' => 'active',
                'phone' => '+63 912 345 6798',
                'emergency_contact' => '+63 912 345 6799',
                'address' => '500 Hospital District, Mandaluyong',
                'profile_data' => [
                    'rating' => 4.9,
                ]
            ],
            [
                'name' => 'James Brown',
                'email' => 'passenger6@abang.com',
                'password' => Hash::make('passenger123'),
                'user_type' => 'passenger',
                'status' => 'active',
                'phone' => '+63 912 345 6800',
                'emergency_contact' => '+63 912 345 6801',
                'address' => '600 School Zone, Marikina',
                'profile_data' => [
                    'rating' => 4.5,
                ]
            ]
        ];

        foreach ($passengers as $passengerData) {
            // Extract profile data
            $profileData = $passengerData['profile_data'];
            unset($passengerData['profile_data']);
            
            // Create the user
            $passenger = User::updateOrCreate(
                ['email' => $passengerData['email']],
                $passengerData
            );

            // Create passenger profile
            PassengerProfile::updateOrCreate(
                ['user_id' => $passenger->id],
                $profileData
            );

            // Create saved locations for each passenger
            $savedLocations = [
                [
                    'user_id' => $passenger->id,
                    'name' => 'Home',
                    'address' => $passenger->address,
                    'latitude' => 14.5995 + (rand(-100, 100) / 1000), // Random nearby coordinates
                    'longitude' => 120.9842 + (rand(-100, 100) / 1000),
                    'is_favorite' => true,
                ],
                [
                    'user_id' => $passenger->id,
                    'name' => 'Work',
                    'address' => 'Office Building, Business District',
                    'latitude' => 14.5500 + (rand(-100, 100) / 1000),
                    'longitude' => 121.0000 + (rand(-100, 100) / 1000),
                    'is_favorite' => true,
                ],
                [
                    'user_id' => $passenger->id,
                    'name' => 'Shopping Mall',
                    'address' => 'SM Mall, Shopping District',
                    'latitude' => 14.5800 + (rand(-100, 100) / 1000),
                    'longitude' => 121.0100 + (rand(-100, 100) / 1000),
                    'is_favorite' => false,
                ]
            ];

            foreach ($savedLocations as $locationData) {
                UserSavedLocation::updateOrCreate(
                    [
                        'user_id' => $locationData['user_id'],
                        'name' => $locationData['name']
                    ],
                    $locationData
                );
            }
        }

        $this->command->info('✅ Passenger users created successfully!');
        $this->command->info('📧 passenger1@abang.com / passenger123');
        $this->command->info('📧 passenger2@abang.com / passenger123');
        $this->command->info('📧 passenger3@abang.com / passenger123');
        $this->command->info('📧 passenger4@abang.com / passenger123');
        $this->command->info('📧 passenger5@abang.com / passenger123');
        $this->command->info('📧 passenger6@abang.com / passenger123');
        $this->command->info('📍 Saved locations created for each passenger!');
    }
}
