<?php

namespace Database\Factories;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActivityLog>
 */
class ActivityLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'action' => $this->faker->randomElement(['created', 'updated', 'reviewed']),
            'module' => $this->faker->randomElement(['drivers', 'vehicles', 'schedules']),
            'subject' => $this->faker->sentence(3),
            'properties' => ['ip' => '127.0.0.1'],
        ];
    }
}
