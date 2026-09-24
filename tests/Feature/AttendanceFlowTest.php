<?php

namespace Tests\Feature;

use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AttendanceFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    private function actAsEmployee(): User
    {
        $employee = Employee::factory()->create();
        $user = User::factory()->withRole('employee')->create();
        $employee->update(['user_id' => $user->id]);

        $this->actingAs($user);

        return $user;
    }

    public function test_employee_can_check_in(): void
    {
        $employee = Employee::factory()->create(['shift_id' => null]);
        $user = User::factory()->withRole('employee')->create();
        $employee->update(['user_id' => $user->id]);

        $this->actingAs($user);

        $this->post(route('attendance.check-in'))
            ->assertRedirect(route('attendance.index'));

        $this->assertDatabaseHas('attendance_logs', [
            'employee_id' => $employee->id,
            'date' => today()->toDateString(),
            'clock_in' => now()->format('H:i:s'),
            'status' => 'present',
            'device_source' => 'web',
        ]);
    }

    public function test_check_in_is_late_after_shift_start(): void
    {
        $shift = Shift::factory()->create(['start_time' => '00:00:00']);
        $employee = Employee::factory()->create(['shift_id' => $shift->id]);
        $user = User::factory()->withRole('employee')->create();
        $employee->update(['user_id' => $user->id]);

        $this->actingAs($user);

        $this->post(route('attendance.check-in'))->assertRedirect();

        $this->assertDatabaseHas('attendance_logs', [
            'date' => today()->toDateString(),
            'status' => 'late',
        ]);
    }

    public function test_employee_cannot_check_in_twice(): void
    {
        $user = $this->actAsEmployee();

        $this->post(route('attendance.check-in'))->assertRedirect();
        $this->post(route('attendance.check-in'))->assertRedirect();

        $this->assertDatabaseCount('attendance_logs', 1);
        $this->assertNotNull(AttendanceLog::where('employee_id', $user->employee->id)->value('clock_in'));
    }

    public function test_employee_can_check_out_after_check_in(): void
    {
        $employee = Employee::factory()->create(['shift_id' => null]);
        $user = User::factory()->withRole('employee')->create();
        $employee->update(['user_id' => $user->id]);

        $this->actingAs($user);

        $this->post(route('attendance.check-in'))->assertRedirect();
        $this->post(route('attendance.check-out'))->assertRedirect();

        $clockOut = AttendanceLog::where('employee_id', $employee->id)->value('clock_out');
        $this->assertNotNull($clockOut);
        $this->assertGreaterThanOrEqual(
            AttendanceLog::where('employee_id', $employee->id)->value('clock_in'),
            $clockOut,
        );
    }

    public function test_employee_cannot_check_out_without_check_in(): void
    {
        $this->actAsEmployee();

        $this->post(route('attendance.check-out'))->assertStatus(422);

        $this->assertDatabaseCount('attendance_logs', 0);
    }

    public function test_employee_can_view_own_attendance_history(): void
    {
        $employee = Employee::factory()->create();
        $user = User::factory()->withRole('employee')->create();
        $employee->update(['user_id' => $user->id]);

        $log = AttendanceLog::factory()->create([
            'employee_id' => $employee->id,
            'date' => today()->subDay()->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('attendance.index'))
            ->assertOk()
            ->assertSee($log->date->format('d M Y'));
    }

    public function test_employee_cannot_access_admin_attendance_pages(): void
    {
        $this->actAsEmployee();

        $this->get(route('attendance.admin.index'))->assertForbidden();
        $this->get(route('attendance.admin.import'))->assertForbidden();
        $this->post(route('attendance.admin.import.store'))->assertForbidden();
    }

    public function test_hr_can_import_attendance_csv(): void
    {
        $employee = Employee::factory()->create(['nik' => 'KRY-HR-01']);
        $hr = User::factory()->withRole('hr')->create();

        $csv = "nik,date,clock_in,clock_out,status\nKRY-HR-01,2026-09-10,08:00:00,17:00:00,present\n";

        $this->actingAs($hr)
            ->post(route('attendance.admin.import.store'), [
                'file' => UploadedFile::fake()->createWithContent('attendance.csv', $csv),
            ])
            ->assertRedirect(route('attendance.admin.import'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('attendance_logs', [
            'employee_id' => $employee->id,
            'date' => '2026-09-10',
            'clock_in' => '08:00:00',
            'status' => 'present',
        ]);
    }

    public function test_hr_can_view_attendance_report(): void
    {
        $employee = Employee::factory()->create();
        $hr = User::factory()->withRole('hr')->create();

        AttendanceLog::factory()->create([
            'employee_id' => $employee->id,
            'date' => today()->toDateString(),
        ]);

        $this->actingAs($hr)
            ->get(route('attendance.admin.index'))
            ->assertOk()
            ->assertSee($employee->full_name)
            ->assertSee($employee->nik);
    }
}
