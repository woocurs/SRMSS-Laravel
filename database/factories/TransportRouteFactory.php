<?php

namespace Database\Factories;

use App\Models\TransportRoute;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TransportRoute>
 */
class TransportRouteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'route_code' => 'RT-'.$this->faker->unique()->numberBetween(10, 99),
            'name' => $this->faker->city().' Express',
            'origin' => $this->faker->city(),
            'destination' => $this->faker->city(),
            'distance_km' => $this->faker->randomFloat(2, 5, 120),
            'estimated_duration_minutes' => $this->faker->numberBetween(20, 180),
            'status' => $this->faker->randomElement(['active', 'active', 'inactive']),
            'google_maps_url' => 'https://maps.google.com',
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
