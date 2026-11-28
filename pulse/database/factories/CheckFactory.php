<?php

namespace Database\Factories;

use App\Models\Check;
use App\Models\Monitor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Check>
 */
class CheckFactory extends Factory
{
    protected $model = Check::class;

    public function definition(): array
    {
        return [
            'monitor_id' => Monitor::factory(),
            'status' => fake()->randomElement(['up', 'down']),
            'status_code' => 200,
            'response_time_ms' => fake()->numberBetween(50, 500),
            'error_message' => null,
            'checked_at' => now(),
        ];
    }

    public function down(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'down',
            'status_code' => null,
            'response_time_ms' => null,
            'error_message' => 'Connection refused',
        ]);
    }

    public function up(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'up',
            'status_code' => 200,
            'response_time_ms' => fake()->numberBetween(50, 500),
            'error_message' => null,
        ]);
    }
}
