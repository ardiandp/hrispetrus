<?php

namespace Database\Factories;

use App\Models\AttendanceLog;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AttendanceLog>
 */
class AttendanceLogFactory extends Factory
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
            'date' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'clock_in' => fake()->time('H:i:s'),
            'clock_out' => fake()->time('H:i:s'),
            'location_lat' => fake()->latitude(-7.5, -6.0),
            'location_lng' => fake()->longitude(106.5, 107.0),
            'status' => fake()->randomElement(['present', 'late', 'absent']),
            'device_source' => fake()->randomElement(['fingerprint', 'mobile', 'csv']),
            'remarks' => null,
        ];
    }
}
