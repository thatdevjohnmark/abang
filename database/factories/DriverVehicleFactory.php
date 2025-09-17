<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DriverVehicle>
 */
class DriverVehicleFactory extends Factory
{
    public const ALLOWED_TYPE = 'Modern Jeepney';

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'driver_id' => User::factory()->driver(),
            'vehicle_type' => self::ALLOWED_TYPE,
            'plate_number' => strtoupper($this->faker->bothify('???-####')),
            'capacity' => $this->faker->randomElement([20, 30, 40]),
        ];
    }

    /**
     * Create vehicle for a specific driver
     */
    public function forDriver(User $driver)
    {
        return $this->state(function (array $attributes) use ($driver) {
            return [
                'driver_id' => $driver->id,
                'operator_id' => $driver->operator_id,
            ];
        });
    }

    /**
     * Create van vehicle (only if enum updated)
     */
    public function van()
    {
        return $this->state(function (array $attributes) {
            return [
                'vehicle_type' => 'Van',
                'capacity' => $this->faker->randomElement([8, 12, 15]),
            ];
        });
    }

    /**
     * Create bus vehicle (only if enum updated)
     */
    public function bus()
    {
        return $this->state(function (array $attributes) {
            return [
                'vehicle_type' => 'Bus',
                'capacity' => $this->faker->randomElement([20, 30, 40]),
            ];
        });
    }
}
