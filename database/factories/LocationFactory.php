<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Location>
 */
class LocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement([
                'San Jose City, Nueva Ecija',
                'Cabanatuan City, Nueva Ecija'
            ]),
            'latitude' => $this->faker->randomElement([
                15.7911, // San Jose City, Nueva Ecija
                15.4869  // Cabanatuan City, Nueva Ecija
            ]),
            'longitude' => $this->faker->randomElement([
                121.0000, // San Jose City, Nueva Ecija
                120.9675  // Cabanatuan City, Nueva Ecija
            ]),
        ];
    }

    /**
     * Create San Jose City location
     */
    public function sanJoseCity()
    {
        return $this->state(function (array $attributes) {
            return [
                'name' => 'San Jose City, Nueva Ecija',
                'latitude' => 15.7911,
                'longitude' => 121.0000,
            ];
        });
    }

    /**
     * Create Cabanatuan location
     */
    public function cabanatuan()
    {
        return $this->state(function (array $attributes) {
            return [
                'name' => 'Cabanatuan City, Nueva Ecija',
                'latitude' => 15.4869,
                'longitude' => 120.9675,
            ];
        });
    }
}
