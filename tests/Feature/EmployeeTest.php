<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /** @test */
    public function employee_belongs_to_user()
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);

        $this->assertEquals($user->id, $employee->user->id);
    }

    /** @test */
    public function employee_has_relationships()
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);

        $this->assertNotNull($employee->user);
        $this->assertNotNull($employee->division);
        $this->assertNotNull($employee->department);
    }

    /** @test */
    public function employee_can_have_manager()
    {
        $manager = Employee::factory()->create();
        $subordinate = Employee::factory()->create(['manager_id' => $manager->id]);

        $this->assertEquals($manager->id, $subordinate->manager->id);
    }

    /** @test */
    public function employee_can_have_position()
    {
        $employee = Employee::factory()->create(['position_id' => 1]);

        $this->assertNotNull($employee->position);
    }
}