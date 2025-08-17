<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserLocation;
use App\Models\DriverVehicle;
use App\Models\Admin;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Get the operator
        $operator = Admin::where('role', 'operator')->first();
        
        // Create 10 drivers with vehicles and locations
        User::factory()->count(10)->driver()->create()->each(function ($driver, $index) use ($operator) {
            // Assign first 5 drivers to the operator
            if ($index < 5 && $operator) {
                $driver->update(['operator_id' => $operator->id]);
            }
            
            // Create vehicle for each driver
            DriverVehicle::factory()->forDriver($driver)->create();
            
            // Create location for each driver
            UserLocation::factory()->forUser($driver)->create();
        });

        // Create 20 passengers with locations
        User::factory()->count(20)->passenger()->create()->each(function ($passenger) {
            // Create location for each passenger
            UserLocation::factory()->forUser($passenger)->create();
        });
    }
}