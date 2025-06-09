<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Device>
 */
class DeviceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_name' => $this->faker->name(),
            'current_flowrate' => $this->faker->randomFloat(2, 0, 100), // e.g., mL/h
            'current_driprate' => $this->faker->numberBetween(0, 120), // e.g., drops/min
            'current_fluidlevel' => $this->faker->randomFloat(2, 0, 1000), // e.g., mL
            'current_tubeblockage' => $this->faker->boolean(10), // 10% chance of true
            'input_flowrate' => $this->faker->optional()->randomFloat(2, 0, 100),
            'input_driprate' => $this->faker->optional()->numberBetween(0, 120),
            'input_tubeblockage' => $this->faker->boolean(20), // 5% chance of true
            'status' => $this->faker->randomElement(['normal', 'warning', 'critical']),
        ];
    }
}
