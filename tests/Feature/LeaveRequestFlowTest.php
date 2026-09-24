<?php

namespace Tests\Feature;

use App\Enums\LeaveRequestStatus;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use App\Notifications\LeaveRequestSubmitted;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    /**
     * Create an employee linked to a user, under a manager user.
     *
     * @return array{0: Employee, 1: User, 2: User}
     */
    private function makeEmployeeWithManager(): array
    {
        $manager = Employee::factory()->create();
        $managerUser = User::factory()->withRole('manager')->create();
        $manager->update(['user_id' => $managerUser->id]);

        $employee = Employee::factory()->create(['manager_id' => $manager->id]);
        $employeeUser = User::factory()->withRole('employee')->create();
        $employee->update(['user_id' => $employeeUser->id]);

        return [$employee, $employeeUser, $managerUser];
    }

    public function test_employee_can_submit_leave_request_and_manager_receives_notification(): void
    {
        [$employee, $employeeUser, $managerUser] = $this->makeEmployeeWithManager();
        $leaveType = LeaveType::factory()->create(['quota_days' => 12]);

        $this->actingAs($employeeUser)
            ->post(route('ess.leave-requests.store'), [
                'leave_type_id' => $leaveType->id,
                'start_date' => '2026-10-05',
                'end_date' => '2026-10-09',
                'reason' => 'Acara keluarga',
            ])
            ->assertRedirect();

        $leaveRequest = LeaveRequest::where('employee_id', $employee->id)->firstOrFail();

        $this->assertDatabaseHas('leave_requests', [
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'start_date' => '2026-10-05',
            'end_date' => '2026-10-09',
            'duration_days' => '5.00',
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $managerUser->id,
        ]);
    }

    public function test_submit_requires_working_days_in_range(): void
    {
        [$employee, $employeeUser] = $this->makeEmployeeWithManager();
        $leaveType = LeaveType::factory()->create(['quota_days' => 12]);

        $this->actingAs($employeeUser)
            ->post(route('ess.leave-requests.store'), [
                'leave_type_id' => $leaveType->id,
                'start_date' => '2026-10-10',
                'end_date' => '2026-10-11',
                'reason' => 'Rentang akhir pekan',
            ])
            ->assertSessionHasErrors('end_date');

        $this->assertDatabaseCount('leave_requests', 0);
    }

    public function test_submit_is_rejected_when_quota_is_exhausted(): void
    {
        [$employee, $employeeUser] = $this->makeEmployeeWithManager();
        $leaveType = LeaveType::factory()->create(['quota_days' => 2]);

        LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'start_date' => '2026-10-05',
            'end_date' => '2026-10-06',
            'duration_days' => 2,
            'status' => LeaveRequestStatus::Approved,
        ]);

        $this->actingAs($employeeUser)
            ->post(route('ess.leave-requests.store'), [
                'leave_type_id' => $leaveType->id,
                'start_date' => '2026-10-12',
                'end_date' => '2026-10-16',
                'reason' => 'Melebihi kuota',
            ])
            ->assertSessionHasErrors('leave_type_id');

        $this->assertDatabaseCount('leave_requests', 1);
    }

    public function test_submit_is_rejected_when_range_overlaps_existing_request(): void
    {
        [$employee, $employeeUser, $managerUser] = $this->makeEmployeeWithManager();
        $leaveType = LeaveType::factory()->create(['quota_days' => 12]);

        LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'start_date' => '2026-10-05',
            'end_date' => '2026-10-09',
            'duration_days' => 5,
            'status' => LeaveRequestStatus::Approved,
        ]);

        $this->actingAs($employeeUser)
            ->post(route('ess.leave-requests.store'), [
                'leave_type_id' => $leaveType->id,
                'start_date' => '2026-10-07',
                'end_date' => '2026-10-11',
                'reason' => 'Bertabrakan dengan cuti aktif',
            ])
            ->assertSessionHasErrors('end_date');

        $this->assertDatabaseCount('leave_requests', 1);
    }

    public function test_manager_can_approve_pending_request_and_employee_is_notified(): void
    {
        [$employee, $employeeUser, $managerUser] = $this->makeEmployeeWithManager();
        $leaveType = LeaveType::factory()->create(['quota_days' => 12]);

        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'start_date' => '2026-10-05',
            'end_date' => '2026-10-09',
            'duration_days' => 5,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $this->actingAs($managerUser)
            ->patch(route('approvals.leave-requests.approve', $leaveRequest))
            ->assertRedirect(route('approvals.leave-requests.index'));

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'approved',
            'approved_by' => $managerUser->id,
        ]);

        $this->assertNotNull($leaveRequest->refresh()->approved_at);

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $employeeUser->id,
        ]);
    }

    public function test_manager_can_reject_pending_request(): void
    {
        [$employee, $employeeUser, $managerUser] = $this->makeEmployeeWithManager();
        $leaveType = LeaveType::factory()->create(['quota_days' => 12]);

        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $this->actingAs($managerUser)
            ->patch(route('approvals.leave-requests.reject', $leaveRequest), [
                'rejection_reason' => 'Penjadwalan bertabrakan dengan proyek',
            ])
            ->assertRedirect(route('approvals.leave-requests.index'));

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'rejected',
            'approved_by' => $managerUser->id,
            'rejection_reason' => 'Penjadwalan bertabrakan dengan proyek',
        ]);
    }

    public function test_rejection_requires_a_reason(): void
    {
        [$employee, $employeeUser, $managerUser] = $this->makeEmployeeWithManager();
        $leaveType = LeaveType::factory()->create(['quota_days' => 12]);

        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $this->actingAs($managerUser)
            ->patch(route('approvals.leave-requests.reject', $leaveRequest))
            ->assertSessionHasErrors('rejection_reason');
    }

    public function test_employee_cannot_approve_a_leave_request(): void
    {
        $manager = Employee::factory()->create();
        $managerUser = User::factory()->withRole('manager')->create();
        $manager->update(['user_id' => $managerUser->id]);

        $employee = Employee::factory()->create(['manager_id' => $manager->id]);
        $employeeUser = User::factory()->withRole('employee')->create();
        $employee->update(['user_id' => $employeeUser->id]);

        $otherEmployee = Employee::factory()->create(['manager_id' => $manager->id]);

        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $otherEmployee->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $this->actingAs($employeeUser)
            ->patch(route('approvals.leave-requests.approve', $leaveRequest))
            ->assertForbidden();

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'pending',
        ]);
    }

    public function test_manager_only_sees_their_subordinates_pending_requests(): void
    {
        [$employee, $employeeUser, $managerUser] = $this->makeEmployeeWithManager();

        LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $unrelated = Employee::factory()->create();
        LeaveRequest::factory()->create([
            'employee_id' => $unrelated->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $response = $this->actingAs($managerUser)
            ->get(route('approvals.leave-requests.index'))
            ->assertOk();

        $response->assertSee($employee->full_name);
        $response->assertDontSee($unrelated->full_name);
    }

    public function test_manager_can_render_approval_review_page(): void
    {
        [$employee, $employeeUser, $managerUser] = $this->makeEmployeeWithManager();
        $leaveType = LeaveType::factory()->create(['quota_days' => 12]);

        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $this->actingAs($managerUser)
            ->get(route('approvals.leave-requests.show', $leaveRequest))
            ->assertOk()
            ->assertSee($employee->full_name)
            ->assertSee(route('approvals.leave-requests.approve', $leaveRequest, false));
    }

    public function test_manager_can_view_and_mark_notifications_as_read(): void
    {
        [$employee, $employeeUser, $managerUser] = $this->makeEmployeeWithManager();
        $leaveType = LeaveType::factory()->create(['quota_days' => 12]);

        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $managerUser->notify(new LeaveRequestSubmitted($leaveRequest));

        $this->actingAs($managerUser)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee($employee->full_name);

        $notification = $managerUser->notifications()->first();

        $this->actingAs($managerUser)
            ->patch(route('notifications.read', $notification->id))
            ->assertRedirect();

        $this->assertNotNull($notification->refresh()->read_at);
    }

    public function test_employee_can_cancel_own_pending_request(): void
    {
        [$employee, $employeeUser] = $this->makeEmployeeWithManager();

        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $this->actingAs($employeeUser)
            ->post(route('ess.leave-requests.cancel', $leaveRequest))
            ->assertRedirect(route('ess.leave-requests.show', $leaveRequest));

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_employee_cannot_view_others_leave_request(): void
    {
        [$employee, $employeeUser, $managerUser] = $this->makeEmployeeWithManager();

        $otherEmployee = Employee::factory()->create(['manager_id' => $employee->id]);
        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $otherEmployee->id,
            'status' => LeaveRequestStatus::Pending,
        ]);

        $this->actingAs($employeeUser)
            ->get(route('ess.leave-requests.show', $leaveRequest))
            ->assertForbidden();
    }
}
