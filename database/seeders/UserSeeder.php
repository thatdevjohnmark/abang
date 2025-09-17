<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserLocation;
use App\Models\DriverVehicle;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create 3 drivers with vehicles and locations
        User::factory()->count(3)->driver()->create()->each(function ($driver) {
            // Create vehicle for each driver
            DriverVehicle::factory()->forDriver($driver)->create();
            
            // Create location for each driver
            UserLocation::factory()->forUser($driver)->create();
        });
    }
}