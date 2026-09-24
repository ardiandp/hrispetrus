<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeaveRequest>
 */
class LeaveRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'leave_type_id' => LeaveType::factory(),
            'start_date' => fake()->dateTimeBetween('now', '+2 months')->format('Y-m-d'),
            'end_date' => fake()->dateTimeBetween('+2 days', '+3 months')->format('Y-m-d'),
            'duration_days' => fake()->randomFloat(1, 1, 5),
            'reason' => fake()->sentence(6),
            'status' => 'pending',
            'approved_by' => null,
            'approved_at' => null,
            'rejection_reason' => null,
        ];
    }
}
