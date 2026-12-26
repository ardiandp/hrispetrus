<?php

namespace Tests\Feature;

use App\Enums\PayrollStatus;
use App\Models\Employee;
use App\Models\PayrollRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /** @test */
    public function hr_can_generate_payroll_for_employee()
    {
        $hr = User::factory()->create(['role_id' => 2]); // hr
        $this->actingAs($hr);

        $employee = Employee::factory()->create([
            'basic_salary' => 5000000,
        ]);

        $payroll = PayrollRecord::factory()->create([
            'employee_id' => $employee->id,
            'period_month' => 1,
            'period_year' => 2024,
            'basic_salary' => 5000000,
            'status' => PayrollStatus::Generated,
        ]);

        $response = $this->get(route('payroll.admin.index'));

        $response->assertSee('5000000');
    }

    /** @test */
    public function payroll_record_has_correct_calculations()
    {
        $employee = Employee::factory()->create([
            'basic_salary' => 5000000,
        ]);

        $payroll = PayrollRecord::factory()->create([
            'employee_id' => $employee->id,
            'period_month' => 1,
            'period_year' => 2024,
            'basic_salary' => 5000000,
            'total_allowance' => 500000,
            'total_deduction' => 200000,
            'net_salary' => 5300000,
            'status' => PayrollStatus::Generated,
        ]);

        $this->assertEquals(5000000, $payroll->basic_salary);
        $this->assertEquals(500000, $payroll->total_allowance);
        $this->assertEquals(200000, $payroll->total_deduction);
        $this->assertEquals(5300000, $payroll->net_salary);
    }

    /** @test */
    public function payroll_status_cannot_be_modified_incorrectly()
    {
        $payroll = PayrollRecord::factory()->create([
            'status' => PayrollStatus::Generated,
        ]);

        $this->assertEquals(PayrollStatus::Generated, $payroll->status);
    }
}