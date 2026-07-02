<?php

namespace Database\Factories;

use App\Models\RouteStop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RouteStop>
 */
class RouteStopFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'stop_order' => $this->faker->numberBetween(1, 10),
            'name' => $this->faker->streetName(),
            'distance_from_origin_km' => $this->faker->randomFloat(2, 1, 80),
        ];
    }
}
