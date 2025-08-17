<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\Route;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create the two specific locations
        $sanJose = Location::firstOrCreate(
            ['name' => 'San Jose City, Nueva Ecija'],
            [
                'latitude' => 15.7911,
                'longitude' => 121.0000,
            ]
        );

        $cabanatuan = Location::firstOrCreate(
            ['name' => 'Cabanatuan City, Nueva Ecija'],
            [
                'latitude' => 15.4869,
                'longitude' => 120.9675,
            ]
        );

        // Create the main route
        Route::firstOrCreate(
            [
                'origin_location_id' => $sanJose->id,
                'destination_location_id' => $cabanatuan->id,
            ],
            [
                'name' => 'San Jose City - Cabanatuan Route',
                'distance_km' => 37.5,
                'estimated_time_min' => 45,
            ]
        );

        // Create an express route option
        Route::firstOrCreate(
            [
                'name' => 'San Jose City - Cabanatuan Express Route',
            ],
            [
                'origin_location_id' => $sanJose->id,
                'destination_location_id' => $cabanatuan->id,
                'distance_km' => 37.5,
                'estimated_time_min' => 35, // Faster
            ]
        );
    }
}
