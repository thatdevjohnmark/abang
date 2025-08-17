<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    public function definition(): array
    {
        $userType = $this->faker->randomElement(['driver', 'passenger']);
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => bcrypt('password'),
            'profile_image' => null,
            'phone' => $this->faker->phoneNumber(),
            'user_type' => $userType,
            'rating' => $this->faker->randomFloat(1, 0, 5),
            'status' => $this->faker->randomElement(['active', 'inactive', 'banned']),
        ];
    }

    /**
     * Indicate that the user is a driver
     */
    public function driver()
    {
        return $this->state(function (array $attributes) {
            return [
                'user_type' => 'driver',
                'status' => 'active',
            ];
        });
    }

    /**
     * Indicate that the user is a passenger
     */
    public function passenger()
    {
        return $this->state(function (array $attributes) {
            return [
                'user_type' => 'passenger',
                'status' => 'active',
            ];
        });
    }
}