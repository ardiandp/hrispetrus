<?php

namespace Database\Factories;

use App\Enums\RecruitmentStatus;
use App\Models\Recruitment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recruitment>
 */
class RecruitmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'job_title' => fake()->jobTitle(),
            'position_id' => null,
            'department_id' => null,
            'quota' => fake()->numberBetween(1, 5),
            'description' => fake()->paragraph(2),
            'requirements' => fake()->paragraph(2),
            'status' => RecruitmentStatus::Pending,
            'requested_by' => User::factory(),
        ];
    }
}
