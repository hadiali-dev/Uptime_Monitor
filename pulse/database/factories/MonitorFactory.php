<?php

namespace Database\Factories;

use App\Models\Monitor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Monitor>
 */
class MonitorFactory extends Factory
{
    protected $model = Monitor::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'url' => fake()->url(),
            'interval_seconds' => 60,
            'is_active' => true,
            'last_checked_at' => null,
            'last_status' => 'up',
            'user_id' => User::factory(),
        ];
    }
}
