<?php

namespace Tests\Unit;

use App\Enums\LeaveRequestStatus;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Services\LeaveService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveServiceTest extends TestCase
{
    use RefreshDatabase;

    public function service(): LeaveService
    {
        return app(LeaveService::class);
    }

    public function test_working_days_excludes_weekends(): void
    {
        $this->assertSame(5, $this->service()->workingDays(
            Carbon::parse('2026-09-28'),
            Carbon::parse('2026-10-02'),
        ));
    }

    public function test_working_days_excludes_holidays(): void
    {
        Holiday::create(['name' => 'Cuti Bersama', 'date' => '2026-09-30']);

        $this->assertSame(4, $this->service()->workingDays(
            Carbon::parse('2026-09-28'),
            Carbon::parse('2026-10-02'),
        ));
    }

    public function test_available_quota_subtracts_approved_and_pending_days(): void
    {
        $employee = Employee::factory()->create();
        $leaveType = LeaveType::factory()->create(['quota_days' => 12]);

        LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'duration_days' => 2,
            'status' => LeaveRequestStatus::Approved,
        ]);

        LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'duration_days' => 1,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $this->assertSame(9.0, $this->service()->availableQuota($employee, $leaveType));
    }

    public function test_rejected_and_cancelled_requests_do_not_consume_quota(): void
    {
        $employee = Employee::factory()->create();
        $leaveType = LeaveType::factory()->create(['quota_days' => 12]);

        LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'duration_days' => 5,
            'status' => LeaveRequestStatus::Rejected,
        ]);

        LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'duration_days' => 3,
            'status' => LeaveRequestStatus::Cancelled,
        ]);

        $this->assertSame(12.0, $this->service()->availableQuota($employee, $leaveType));
    }

    public function test_has_overlap_detects_conflicting_ranges(): void
    {
        $employee = Employee::factory()->create();

        LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'start_date' => '2026-10-05',
            'end_date' => '2026-10-09',
            'status' => LeaveRequestStatus::Approved,
        ]);

        $this->assertTrue($this->service()->hasOverlap($employee, '2026-10-08', '2026-10-12'));
        $this->assertFalse($this->service()->hasOverlap($employee, '2026-10-12', '2026-10-16'));
    }

    public function test_has_overlap_ignores_cancelled_and_rejected_requests(): void
    {
        $employee = Employee::factory()->create();

        LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'start_date' => '2026-10-05',
            'end_date' => '2026-10-09',
            'status' => LeaveRequestStatus::Cancelled,
        ]);

        $this->assertFalse($this->service()->hasOverlap($employee, '2026-10-05', '2026-10-09'));
    }
}
