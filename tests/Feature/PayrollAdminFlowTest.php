<?php

namespace Tests\Feature;

use App\Enums\AttendanceStatus;
use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\PayrollRecord;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollAdminFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    private function createHr(): User
    {
        return User::factory()->withRole('hr')->create();
    }

    public function test_hr_can_generate_payroll_for_period(): void
    {
        $employee = Employee::factory()->create(['basic_salary' => 5_000_000]);

        AttendanceLog::factory()->create([
            'employee_id' => $employee->id,
            'date' => '2026-09-01',
            'status' => AttendanceStatus::Absent,
        ]);
        AttendanceLog::factory()->create([
            'employee_id' => $employee->id,
            'date' => '2026-09-02',
            'status' => AttendanceStatus::Late,
        ]);

        $this->actingAs($this->createHr())
            ->post(route('payroll.admin.generate'), ['period' => '2026-09'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('payroll_records', [
            'employee_id' => $employee->id,
            'period_month' => 9,
            'period_year' => 2026,
            'status' => 'pending',
        ]);
    }

    public function test_employee_cannot_access_admin_payroll(): void
    {
        $employee = Employee::factory()->create();
        $user = User::factory()->withRole('employee')->create();
        $employee->update(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get(route('payroll.admin.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('payroll.admin.generate'), ['period' => '2026-09'])
            ->assertForbidden();
    }

    public function test_hr_can_edit_and_recompute_net_salary(): void
    {
        $employee = Employee::factory()->create();
        $record = PayrollRecord::create([
            'employee_id' => $employee->id,
            'period_month' => 9,
            'period_year' => 2026,
            'basic_salary' => 5_000_000,
            'total_allowance' => 0,
            'total_deduction' => 0,
            'net_salary' => 5_000_000,
            'status' => 'pending',
        ]);

        $this->actingAs($this->createHr())
            ->put(route('payroll.admin.update', $record), [
                'basic_salary' => 6_000_000,
                'total_allowance' => 500_000,
                'total_deduction' => 200_000,
                'status' => 'processed',
            ])
            ->assertRedirect();

        $record->refresh();
        $this->assertSame(6_000_000.0, (float) $record->basic_salary);
        $this->assertSame(6_300_000.0, (float) $record->net_salary);
        $this->assertSame('processed', $record->status->value);
    }

    public function test_paid_payroll_cannot_be_edited(): void
    {
        $employee = Employee::factory()->create();
        $record = PayrollRecord::create([
            'employee_id' => $employee->id,
            'period_month' => 9,
            'period_year' => 2026,
            'basic_salary' => 5_000_000,
            'total_allowance' => 0,
            'total_deduction' => 0,
            'net_salary' => 5_000_000,
            'status' => 'paid',
        ]);

        $this->actingAs($this->createHr())
            ->get(route('payroll.admin.edit', $record))
            ->assertForbidden();

        $this->actingAs($this->createHr())
            ->put(route('payroll.admin.update', $record), [
                'basic_salary' => 6_000_000,
                'total_allowance' => 0,
                'total_deduction' => 0,
                'status' => 'paid',
            ])
            ->assertForbidden();
    }

    public function test_hr_can_view_slip_and_report(): void
    {
        $employee = Employee::factory()->create();
        $record = PayrollRecord::factory()->create([
            'employee_id' => $employee->id,
            'period_month' => 9,
            'period_year' => 2026,
            'status' => 'processed',
        ]);

        $this->actingAs($this->createHr())
            ->get(route('payroll.admin.index', ['month' => '2026-09']))
            ->assertOk()
            ->assertSee($employee->full_name);

        $this->actingAs($this->createHr())
            ->get(route('payroll.admin.show', $record))
            ->assertOk()
            ->assertSee($employee->full_name);
    }

    public function test_generate_rejects_invalid_period_format(): void
    {
        $this->actingAs($this->createHr())
            ->post(route('payroll.admin.generate'), ['period' => 'invalid'])
            ->assertSessionHasErrors('period');
    }
}
