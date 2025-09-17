<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserLocation;

class DriverLocationSeeder extends Seeder
{
    public function run(): void
    {
        // Metro Manila center (approx)
        $centerLat = 14.5995;
        $centerLng = 120.9842;

        // Seed a location for every driver
        $drivers = User::where('user_type', 'driver')->get();

        foreach ($drivers as $driver) {
            // Random offset ~ up to ~6km
            $latOffset = (mt_rand(-3000, 3000)) / 100000; // ~±0.03°
            $lngOffset = (mt_rand(-3000, 3000)) / 100000; // ~±0.03°

            $lat = round($centerLat + $latOffset, 6);
            $lng = round($centerLng + $lngOffset, 6);

            UserLocation::updateOrCreate(
                ['user_id' => $driver->id],
                [
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'heading' => mt_rand(0, 359),
                    'speed' => mt_rand(0, 60), // km/h approx
                    'accuracy' => mt_rand(5, 25), // meters
                    'updated_at' => now(),
                ]
            );
        }

        $this->command->info('🚗 Seeded current locations for ' . $drivers->count() . ' drivers.');
    }
}
