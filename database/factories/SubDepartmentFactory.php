<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\SubDepartment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SubDepartment>
 */
class SubDepartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->word();

        return [
            'department_id' => Department::factory(),
            'name' => Str::headline($name),
            'code' => strtoupper(Str::limit($name, 8, '')).'-'.fake()->unique()->numerify('##'),
        ];
    }
}
