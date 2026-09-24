<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\PayrollRecord;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollOwnSlipTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    private function createEmployeeUser(): User
    {
        $employee = Employee::factory()->create();
        $user = User::factory()->withRole('employee')->create();
        $employee->update(['user_id' => $user->id]);

        return $user;
    }

    public function test_employee_sees_only_own_slip_in_list(): void
    {
        $user = $this->createEmployeeUser();
        $foreignEmployee = Employee::factory()->create();

        PayrollRecord::factory()->create([
            'employee_id' => $user->employee->id,
            'period_month' => 9,
            'period_year' => 2026,
            'status' => 'processed',
        ]);
        PayrollRecord::factory()->create([
            'employee_id' => $foreignEmployee->id,
            'period_month' => 10,
            'period_year' => 2026,
            'status' => 'paid',
        ]);

        $response = $this->actingAs($user)->get(route('payroll.index'))->assertOk();

        $response->assertSee('9 / 2026');
        $response->assertDontSee('10 / 2026');
    }

    public function test_employee_can_view_own_slip(): void
    {
        $user = $this->createEmployeeUser();
        $record = PayrollRecord::factory()->create([
            'employee_id' => $user->employee->id,
            'period_month' => 9,
            'period_year' => 2026,
            'status' => 'processed',
        ]);

        $this->actingAs($user)
            ->get(route('payroll.show', $record))
            ->assertOk()
            ->assertSee($user->employee->full_name);
    }

    public function test_employee_cannot_view_other_employees_slip(): void
    {
        $user = $this->createEmployeeUser();
        $record = PayrollRecord::factory()->create([
            'employee_id' => Employee::factory()->create()->id,
            'status' => 'processed',
        ]);

        $this->actingAs($user)
            ->get(route('payroll.show', $record))
            ->assertForbidden();
    }

    public function test_hr_can_view_any_slip(): void
    {
        $employee = Employee::factory()->create();
        $record = PayrollRecord::factory()->create([
            'employee_id' => $employee->id,
            'status' => 'processed',
        ]);
        $hr = User::factory()->withRole('hr')->create();

        $this->actingAs($hr)
            ->get(route('payroll.show', $record))
            ->assertOk()
            ->assertSee($employee->full_name);
    }
}
