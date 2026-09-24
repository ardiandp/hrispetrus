<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Division;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Department>
 */
class DepartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'division_id' => Division::factory(),
            'name' => $name,
            'code' => strtoupper(Str::limit(str_replace(' ', '', $name), 5, '')).'-'.fake()->unique()->numerify('##'),
        ];
    }
}
