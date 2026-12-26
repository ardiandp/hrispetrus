<?php

namespace Tests\Feature;

use App\Models\AttendanceLog;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /** @test */
    public function employee_can_check_in()
    {
        $employee = Employee::factory()->create();

        $this->actingAs($employee->user);

        $response = $this->post(route('attendance.check-in'));

        $this->assertDatabaseHas('attendance_logs', [
            'employee_id' => $employee->id,
            'clock_in' => null, // will be set by the service
        ]);

        $response->assertSessionHas('success', 'Berhasil check in.');
    }

    /** @test */
    public function employee_can_check_out()
    {
        $employee = Employee::factory()->create();

        // First check in
        AttendanceLog::factory()->create([
            'employee_id' => $employee->id,
            'clock_in' => now()->format('H:i:s'),
        ]);

        $this->actingAs($employee->user);

        $response = $this->post(route('attendance.check-out'));

        $this->assertDatabaseHas('attendance_logs', [
            'employee_id' => $employee->id,
            'clock_out' => null, // will be set by the test
        ]);

        $response->assertSessionHas('success', 'Berhasil check out.');
    }

    /** @test */
    public function employee_cannot_check_in_twice_daily()
    {
        $employee = Employee::factory()->create();

        // Already checked in today
        AttendanceLog::factory()->create([
            'employee_id' => $employee->id,
            'clock_in' => now()->format('H:i:s'),
            'date' => now()->toDateString(),
        ]);

        $this->actingAs($employee->user);

        $response = $this->post(route('attendance.check-in'));

        $response->assertSessionHas('info', 'Anda sudah check in hari ini');
    }

    /** @test */
    public function admin_can_import_attendance()
    {
        $admin = User::factory()->create(['role_id' => 1]); // super-admin or hr
        $this->actingAs($admin);

        $employee = Employee::factory()->create();

        $response = $this->get(route('attendance.admin.import'));

        $response->assertStatus(200);
    }
}