<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fleet_no' => 'BUS-'.$this->faker->unique()->numberBetween(100, 999),
            'registration_no' => strtoupper($this->faker->unique()->bothify('??-####')),
            'make' => $this->faker->randomElement(['Ashok Leyland', 'Tata', 'Volvo', 'Yutong']),
            'model' => $this->faker->randomElement(['CityRide', 'MetroLine', 'InterCity']),
            'year' => $this->faker->numberBetween(2012, now()->year),
            'capacity' => $this->faker->randomElement([32, 45, 54]),
            'mileage_km' => $this->faker->numberBetween(20000, 450000),
            'fuel_type' => $this->faker->randomElement(['diesel', 'hybrid']),
            'fuel_tank_capacity_liters' => $this->faker->numberBetween(120, 250),
            'availability_status' => $this->faker->randomElement(['available', 'assigned', 'maintenance']),
            'last_service_at' => $this->faker->dateTimeBetween('-6 months', '-1 month'),
            'next_service_due_at' => $this->faker->dateTimeBetween('+1 month', '+6 months'),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
