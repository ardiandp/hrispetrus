<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /** @test */
    public function leave_approval_sends_notification_to_employee()
    {
        $superAdmin = User::factory()->create(['role_id' => 1]); // Super admin
        $employee = Employee::factory()->create();
        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'status' => 'pending',
        ]);

        $this->actingAs($superAdmin);

        $response = $this->patch(route('leave-requests.approve', $leaveRequest));

        // Check that notification was created
        $this->assertDatabaseHas('notifications', [
            'type' => 'App\Notifications\LeaveRequestDecided',
            'notifiable_id' => $employee->id,
            'data' => json_encode(['leave_request_id' => $leaveRequest->id]),
        ]);

        $response->assertSessionHas('success', 'Pengajuan cuti disetujui.');
    }

    /** @test */
    public function hr_can_view_notifications()
    {
        $hr = User::factory()->create(['role_id' => 2]); // HR
        $this->actingAs($hr);

        $response = $this->get('/notifications');

        $response->assertStatus(200);
    }

    /** @test */
    public function user_can_mark_notification_as_read()
    {
        $user = User::factory()->create();
        $notification = Notification::factory()->create(['type' => 'test', 'notifiable_id' => $user->id]);

        $this->actingAs($user);

        $response = $this->patch('/notifications/' . $notification->id . '/read');

        $notification->refresh();
        $notification->read_at->shouldNotBeNull();

        $response->assertSessionHas('success');
    }
}