<?php

namespace Database\Factories;

use App\Models\FuelLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FuelLog>
 */
class FuelLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fuel_date' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'liters' => $liters = $this->faker->randomFloat(2, 20, 140),
            'cost_per_liter' => $cost = $this->faker->randomFloat(2, 300, 420),
            'total_cost' => $liters * $cost,
            'odometer_km' => $this->faker->numberBetween(20000, 450000),
            'station' => $this->faker->company(),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
