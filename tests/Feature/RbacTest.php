<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('master.divisions.index'))->assertRedirect(route('login'));
    }

    public function test_employee_cannot_access_master_routes(): void
    {
        $user = User::factory()->withRole('employee')->create();

        $this->actingAs($user)
            ->get(route('master.divisions.index'))
            ->assertForbidden();
    }

    public function test_hr_can_access_master_routes(): void
    {
        $user = User::factory()->withRole('hr')->create();

        $this->actingAs($user)
            ->get(route('master.divisions.index'))
            ->assertOk();
    }

    public function test_ga_can_access_checklist_master_routes(): void
    {
        $user = User::factory()->withRole('ga')->create();

        $this->actingAs($user)
            ->get(route('master.shifts.index'))
            ->assertOk();
    }

    public function test_super_admin_can_access_all_master_routes(): void
    {
        $user = User::factory()->withRole('super-admin')->create();

        $this->actingAs($user)
            ->get(route('master.employees.index'))
            ->assertOk();
    }
}
