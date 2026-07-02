<?php

namespace Database\Factories;

use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Driver>
 */
class DriverFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_no' => 'DRV-'.$this->faker->unique()->numberBetween(1000, 9999),
            'name' => $this->faker->name(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'license_number' => 'LIC-'.$this->faker->unique()->numberBetween(100000, 999999),
            'license_class' => $this->faker->randomElement(['B', 'C', 'D']),
            'license_expires_at' => $this->faker->dateTimeBetween('+1 year', '+5 years'),
            'availability_status' => $this->faker->randomElement(['available', 'available', 'assigned', 'on_leave']),
            'years_experience' => $this->faker->numberBetween(1, 25),
            'address' => $this->faker->address(),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
