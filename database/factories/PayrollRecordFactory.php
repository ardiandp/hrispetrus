<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\PayrollRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PayrollRecord>
 */
class PayrollRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $basicSalary = fake()->numberBetween(3_000_000, 20_000_000);
        $totalAllowance = fake()->numberBetween(0, 2_000_000);
        $totalDeduction = fake()->numberBetween(0, 1_000_000);

        return [
            'employee_id' => Employee::factory(),
            'period_month' => fake()->numberBetween(1, 12),
            'period_year' => fake()->numberBetween(now()->year - 1, now()->year),
            'basic_salary' => $basicSalary,
            'total_allowance' => $totalAllowance,
            'total_deduction' => $totalDeduction,
            'net_salary' => $basicSalary + $totalAllowance - $totalDeduction,
            'slip_pdf_path' => null,
            'status' => 'pending',
        ];
    }
}
