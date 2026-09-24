<?php

namespace Database\Factories;

use App\Models\LeaveType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<LeaveType>
 */
class LeaveTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement(
            ['Cuti Tahunan', 'Cuti Sakit', 'Cuti Melahirkan', 'Izin Khusus', 'Dinas Luar', 'Ganti Libur'],
        );

        return [
            'name' => $name,
            'code' => strtoupper(Str::slug($name)),
            'quota_days' => fake()->numberBetween(0, 12),
            'is_paid' => fake()->boolean(),
            'is_active' => true,
        ];
    }
}
