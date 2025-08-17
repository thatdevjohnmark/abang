<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\Route;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Route>
 */
class RouteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Get or create the two specific locations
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

        // Calculate actual distance (approximately 35-40 km)
        $distance = 37.5; // km
        $estimatedTime = 45; // minutes (typical travel time)

        return [
            'name' => 'San Jose City - Cabanatuan Route',
            'origin_location_id' => $sanJose->id,
            'destination_location_id' => $cabanatuan->id,
            'distance_km' => $distance,
            'estimated_time_min' => $estimatedTime,
        ];
    }

    /**
     * Create the specific route from San Jose to Cabanatuan
     */
    public function sanJoseToCabanatuan()
    {
        return $this->state(function (array $attributes) {
            return [
                'name' => 'San Jose City - Cabanatuan Route',
                'distance_km' => 37.5,
                'estimated_time_min' => 45,
            ];
        });
    }

    /**
     * Create express route (faster)
     */
    public function express()
    {
        return $this->state(function (array $attributes) {
            return [
                'name' => 'San Jose City - Cabanatuan Express Route',
                'estimated_time_min' => 35, // Faster route
            ];
        });
    }

    /**
     * Create regular route (normal speed)
     */
    public function regular()
    {
        return $this->state(function (array $attributes) {
            return [
                'name' => 'San Jose City - Cabanatuan Regular Route',
                'estimated_time_min' => 45, // Normal route
            ];
        });
    }
}
