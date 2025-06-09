<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Device;
use App\Models\Notification;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create 5 devices
        Device::factory()->count(5)->create();

        // Create 2 notifications for each device
        $devices = Device::all();

        foreach ($devices as $device) {
            Notification::factory()->count(2)->create([
                'device_id' => $device->id,
            ]);
        }
    }
}
