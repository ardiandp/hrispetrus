<?php

namespace Tests\Feature;

use App\Enums\LeaveRequestStatus;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /** @test */
    public function super_admin_can_approve_leave_request()
    {
        $superAdmin = User::factory()->create(['role_id' => 1]); // super-admin
        $this->actingAs($superAdmin);

        $employee = Employee::factory()->create();
        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $response = $this->patch(route('leave-requests.approve', $leaveRequest));

        $leaveRequest->refresh();

        $leaveRequest->status->shouldBe(LeaveRequestStatus::Approved);
        $leaveRequest->approved_by->shouldBe($superAdmin->id);
        $leaveRequest->approved_at->shouldNotBeNull();

        $response->assertRedirect(route('approvals.leave-requests.index'));
        $response->assertSessionHas('success', 'Pengajuan cuti disetujui.');
    }

    /** @test */
    public function super_admin_can_reject_leave_request()
    {
        $superAdmin = User::factory()->create(['role_id' => 1]); // super-admin
        $this->actingAs($superAdmin);

        $employee = Employee::factory()->create();
        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $response = $this->patch(route('leave-requests.reject', $leaveRequest), [
            'rejection_reason' => 'Alasan penolakan',
        ]);

        $leaveRequest->refresh();

        $leaveRequest->status->shouldBe(LeaveRequestStatus::Rejected);
        $leaveRequest->approved_by->shouldBe($superAdmin->id);
        $leaveRequest->rejection_reason->shouldBe('Alasan penolakan');

        $response->assertRedirect(route('approvals.leave-requests.index'));
        $response->assertSessionHas('success', 'Pengajuan cuti ditolak.');
    }

    /** @test */
    public function manager_can_approve_their_subordinate_leave_request()
    {
        $manager = User::factory()->create(['role_id' => 3]); // manager
        $employeeUnderManager = Employee::factory()->create(['manager_id' => $manager->employee->id]);
        $this->actingAs($manager);

        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employeeUnderManager->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $response = $this->patch(route('leave-requests.approve', $leaveRequest));

        $leaveRequest->refresh();

        $leaveRequest->status->shouldBe(LeaveRequestStatus::Approved);
        $leaveRequest->approved_by->shouldBe($manager->id);

        $response->assertRedirect(route('approvals.leave-requests.index'));
        $response->assertSessionHas('success', 'Pengajuan cuti disetujui.');
    }

    /** @test */
    public function regular_employee_cannot_approve_leave_request()
    {
        $employee = Employee::factory()->create();
        $this->actingAs($employee->user);

        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $response = $this->patch(route('leave-requests.approve', $leaveRequest));

        $leaveRequest->refresh();

        $leaveRequest->status->shouldBe(LeaveRequestStatus::Pending);

        $response->assertStatus(403);
    }

    /** @test */
    public function cannot_reject_already_processed_leave_request()
    {
        $superAdmin = User::factory()->create(['role_id' => 1]); // super-admin
        $this->actingAs($superAdmin);

        $employee = Employee::factory()->create();
        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'status' => LeaveRequestStatus::Approved,
        ]);

        $response = $this->patch(route('leave-requests.reject', $leaveRequest), [
            'rejection_reason' => 'Alasan',
        ]);

        $leaveRequest->refresh();

        $leaveRequest->status->shouldBe(LeaveRequestStatus::Approved);

        $response->assertStatus(422);
    }
}