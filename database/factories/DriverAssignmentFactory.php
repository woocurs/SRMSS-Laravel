<?php

namespace Database\Factories;

use App\Models\DriverAssignment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DriverAssignment>
 */
class DriverAssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'assigned_date' => $this->faker->dateTimeBetween('-1 month', '+1 month'),
            'start_time' => '08:00',
            'end_time' => '10:00',
            'status' => $this->faker->randomElement(['planned', 'completed']),
        ];
    }
}
