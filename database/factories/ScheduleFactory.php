<?php

namespace Database\Factories;

use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Schedule>
 */
class ScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'departure_time' => '08:00',
            'arrival_time' => '10:00',
            'frequency' => $this->faker->randomElement(['daily', 'weekly', 'monthly']),
            'status' => $this->faker->randomElement(['scheduled', 'completed']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
