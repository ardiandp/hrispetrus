<?php

namespace Database\Factories;

use App\Models\ActivityLog;
use App\Models\User;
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
            'user_id' => User::factory(),
            'action' => fake()->randomElement(['create', 'update', 'delete']),
            'table_name' => fake()->randomElement(['employees', 'leave_requests', 'documents']),
            'record_id' => fake()->numberBetween(1, 1000),
            'old_data' => [],
            'new_data' => ['full_name' => fake()->name()],
            'ip_address' => fake()->ipv4(),
        ];
    }
}
