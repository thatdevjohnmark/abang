<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting database seeding...');
        
        $this->call([
            PermissionSeeder::class,
            RolePermissionSeeder::class,
            SuperadminSeeder::class,
            AdminSeeder::class,
            OperatorSeeder::class,
            DriverSeeder::class,
            PassengerSeeder::class,
            ReportTestingSeeder::class, // Added for report testing
        ]);
        
        $this->command->info('🎉 Database seeding completed successfully!');
        $this->command->info('📊 All roles and users have been created!');
    }
}