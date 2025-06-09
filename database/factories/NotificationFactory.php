<?php

namespace Database\Factories;

use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Notification>
 */
class NotificationFactory extends Factory
{
    public function definition(): array
    {
        $status = $this->faker->randomElement(['normal', 'warning', 'critical']);

        return [
            'device_id' => Device::factory(), // creates a new Device if needed
            'status' => $status,
            'message' => match ($status) {
                'normal' => 'Action Required Soon',
                'warning' => 'Low Fluid Alert!',
                'critical' => 'Empty IV Bag - Urgent Action Required',
            },
        ];
    }
}
