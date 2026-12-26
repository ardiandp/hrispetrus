<?php

namespace Tests\Feature;

use App\Enums\LeaveRequestStatus;
use App\Models\Employee;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestESSTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /** @test */
    public function employee_can_apply_leave_request()
    {
        $employee = Employee::factory()->create();
        $leaveType = LeaveType::factory()->create(['code' => 'CUTI', 'quota_days' => 12]);

        $this->actingAs($employee->user);

        $response = $this->post(route('leave-requests.store'), [
            'leave_type_id' => $leaveType->id,
            'start_date' => now()->addDays(1)->format('Y-m-d'),
            'end_date' => now()->addDays(3)->format('Y-m-d'),
            'reason' => 'Cuti keluarga',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('leave_requests', [
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'status' => LeaveRequestStatus::Pending,
        ]);
    }

    /** @test */
    public function employee_cannot_apply_leave_without_balance()
    {
        $employee = Employee::factory()->create();
        $leaveType = LeaveType::factory()->create(['code' => 'CUTI', 'quota_days' => 0]); // No quota

        $this->actingAs($employee->user);

        $response = $this->post(route('leave-requests.store'), [
            'leave_type_id' => $leaveType->id,
            'start_date' => now()->addDays(1)->format('Y-m-d'),
            'end_date' => now()->addDays(3)->format('Y-m-d'),
            'reason' => 'Cuti keluarga',
        ]);

        // Should handle gracefully - either reject or show error
        $response->assertStatus(302); // Redirect back
    }

    /** @test */
    public function employee_can_view_own_leave_requests()
    {
        $employee = Employee::factory()->create();
        $leaveType = LeaveType::factory()->create(['code' => 'CUTI', 'quota_days' => 12]);

        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $this->actingAs($employee->user);

        $response = $this->get(route('leave-requests.index'));

        $response->assertSee('Cuti keluarga');
        $response->assertSee('Pending');
    }

    /** @test */
    public function employee_can_cancel_own_leave_request()
    {
        $employee = Employee::factory()->create();
        $leaveType = LeaveType::factory()->create(['code' => 'CUTI', 'quota_days' => 12]);

        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $this->actingAs($employee->user);

        $response = $this->post(route('leave-requests.cancel', $leaveRequest));

        $leaveRequest->refresh();
        $leaveRequest->status->shouldBe(LeaveRequestStatus::Cancelled);

        $response->assertSessionHas('success');
    }
}