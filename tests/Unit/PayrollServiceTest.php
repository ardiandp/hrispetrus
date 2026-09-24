<?php

namespace Tests\Unit;

use App\Enums\AttendanceStatus;
use App\Enums\PayrollStatus;
use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\PayrollRecord;
use App\Services\PayrollService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollServiceTest extends TestCase
{
    use RefreshDatabase;

    private function service(array $config = []): PayrollService
    {
        return app(PayrollService::class, $config);
    }

    public function test_generate_creates_record_without_deduction_when_no_attendance(): void
    {
        $employee = Employee::factory()->create(['basic_salary' => 5_000_000]);

        $result = $this->service()->generate(9, 2026);

        $this->assertSame(['generated' => 1, 'updated' => 0, 'skipped' => 0], $result);

        $record = PayrollRecord::where('employee_id', $employee->id)->sole();
        $this->assertSame(5_000_000.0, (float) $record->basic_salary);
        $this->assertSame(0.0, (float) $record->total_allowance);
        $this->assertSame(0.0, (float) $record->total_deduction);
        $this->assertSame(5_000_000.0, (float) $record->net_salary);
        $this->assertSame(PayrollStatus::Pending, $record->status);
    }

    public function test_generate_applies_late_and_absence_deductions(): void
    {
        $employee = Employee::factory()->create(['basic_salary' => 5_000_000]);
        $start = CarbonImmutable::create(2026, 9, 1)->startOfDay();
        $end = $start->endOfMonth();

        AttendanceLog::factory()->create([
            'employee_id' => $employee->id,
            'date' => '2026-09-01',
            'status' => AttendanceStatus::Absent,
        ]);
        AttendanceLog::factory()->create([
            'employee_id' => $employee->id,
            'date' => '2026-09-02',
            'status' => AttendanceStatus::Absent,
        ]);
        AttendanceLog::factory()->create([
            'employee_id' => $employee->id,
            'date' => '2026-09-03',
            'status' => AttendanceStatus::Late,
        ]);
        AttendanceLog::factory()->create([
            'employee_id' => $employee->id,
            'date' => '2026-09-04',
            'status' => AttendanceStatus::Late,
        ]);

        $this->service()->generate(9, 2026);

        $workingDays = app(PayrollService::class)->workingDays($start, $end);
        $dailyRate = round(5_000_000 / $workingDays, 2);
        $expectedDeduction = round(2 * $dailyRate + 2 * $dailyRate * 0.25, 2);

        $record = PayrollRecord::where('employee_id', $employee->id)->sole();
        $this->assertSame($expectedDeduction, (float) $record->total_deduction);
        $this->assertSame(round(5_000_000 - $expectedDeduction, 2), (float) $record->net_salary);
    }

    public function test_generate_upserts_same_period_without_duplicating(): void
    {
        $employee = Employee::factory()->create(['basic_salary' => 4_000_000]);

        $first = $this->service()->generate(9, 2026);
        $this->assertSame(1, $first['generated']);

        $second = $this->service()->generate(9, 2026);
        $this->assertSame(1, $second['updated']);

        $this->assertDatabaseCount('payroll_records', 1);
    }

    public function test_generate_skips_employees_with_paid_record(): void
    {
        $employee = Employee::factory()->create(['basic_salary' => 4_000_000]);

        $this->service()->generate(9, 2026);
        PayrollRecord::where('employee_id', $employee->id)->update(['status' => PayrollStatus::Paid]);

        $result = $this->service()->generate(9, 2026);

        $this->assertSame(['generated' => 0, 'updated' => 0, 'skipped' => 1], $result);
    }

    public function test_generate_skips_inactive_and_resigned_employees(): void
    {
        $inactive = Employee::factory()->create(['basic_salary' => 3_000_000, 'is_active' => false]);
        $resigned = Employee::factory()->create([
            'basic_salary' => 3_000_000,
            'resignation_date' => '2026-05-31',
        ]);

        $this->service()->generate(9, 2026);

        $this->assertDatabaseMissing('payroll_records', ['employee_id' => $inactive->id]);
        $this->assertDatabaseMissing('payroll_records', ['employee_id' => $resigned->id]);
    }

    public function test_generate_skips_employee_joining_after_period(): void
    {
        Employee::factory()->create(['basic_salary' => 3_000_000, 'join_date' => '2026-10-01']);

        $result = $this->service()->generate(9, 2026);

        $this->assertSame(1, $result['skipped']);
        $this->assertDatabaseCount('payroll_records', 0);
    }

    public function test_save_for_employee_creates_record(): void
    {
        $employee = Employee::factory()->create(['basic_salary' => 6_000_000]);

        [$isNew, $record] = $this->service()->saveForEmployee($employee, 9, 2026);

        $this->assertTrue($isNew);
        $this->assertSame(6_000_000.0, (float) $record->net_salary);
    }
}
