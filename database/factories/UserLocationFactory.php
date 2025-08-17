<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserLocation>
 */
class UserLocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'latitude' => $this->faker->latitude(15.4, 15.9), // Philippines coordinates
            'longitude' => $this->faker->longitude(120.9, 121.1),
            'speed' => $this->faker->randomFloat(2, 0, 120),
        ];
    }

    /**
     * Create location for a specific user
     */
    public function forUser(User $user)
    {
        return $this->state(function (array $attributes) use ($user) {
            return [
                'user_id' => $user->id,
            ];
        });
    }

    /**
     * Create location with specific coordinates
     */
    public function atLocation($latitude, $longitude)
    {
        return $this->state(function (array $attributes) use ($latitude, $longitude) {
            return [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ];
        });
    }
}
