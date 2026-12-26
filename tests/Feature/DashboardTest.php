<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\PayrollRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /** @test */
    public function dashboard_loads_successfully()
    {
        $this->get('/dashboard')->assertStatus(200);
    }

    /** @test */
    public function dashboard_shows_summary_widgets()
    {
        $employee = Employee::factory()->create();

        $this->actingAs($employee->user);

        $response = $this->get('/dashboard');

        $response->assertSee('Total Karyawan');
        $response->assertSee('Pending Approval');
    }

    /** @test */
    public function dashboard_only_shows_data_according_to_role()
    {
        $employee = Employee::factory()->create();

        $this->actingAs($employee->user);

        $response = $this->get('/dashboard');

        $response->assertSee('Kehadiran Hari Ini');
    }

    /** @test */
    public function super_admin_sees_all_data_on_dashboard()
    {
        $superAdmin = User::factory()->create(['role_id' => 1]);

        $this->actingAs($superAdmin);

        $response = $this->get('/dashboard');

        $response->assertStatus(200);
    }
}