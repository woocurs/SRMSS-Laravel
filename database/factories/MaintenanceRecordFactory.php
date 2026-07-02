<?php

namespace Database\Factories;

use App\Models\MaintenanceRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaintenanceRecord>
 */
class MaintenanceRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['preventive', 'repair', 'inspection']),
            'title' => $this->faker->randomElement(['Oil service', 'Brake inspection', 'Engine repair']),
            'service_date' => $this->faker->dateTimeBetween('-3 months', '+1 month'),
            'next_due_date' => $this->faker->dateTimeBetween('+1 month', '+6 months'),
            'odometer_km' => $this->faker->numberBetween(20000, 450000),
            'cost' => $this->faker->randomFloat(2, 5000, 150000),
            'vendor' => $this->faker->company(),
            'status' => $this->faker->randomElement(['scheduled', 'completed']),
            'description' => $this->faker->sentence(),
        ];
    }
}
