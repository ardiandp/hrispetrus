<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Shift;
use App\Models\SubDepartment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gender = fake()->randomElement(['Laki-laki', 'Perempuan']);

        return [
            'user_id' => null,
            'nik' => fake()->unique()->numerify('###-####-####'),
            'full_name' => fake()->name(),
            'gender' => $gender,
            'birth_date' => fake()->dateTimeBetween('-50 years', '-20 years')->format('Y-m-d'),
            'mobile_phone' => '+62 8'.fake()->numerify('##########'),
            'photo_path' => null,
            'division_id' => Division::factory(),
            'department_id' => Department::factory(),
            'sub_department_id' => SubDepartment::factory(),
            'position_id' => Position::factory(),
            'manager_id' => null,
            'shift_id' => Shift::factory(),
            'join_date' => fake()->dateTimeBetween('-10 years', 'now')->format('Y-m-d'),
            'resignation_date' => null,
            'is_active' => true,
            'basic_salary' => fake()->numberBetween(3_000_000, 20_000_000),
        ];
    }
}
